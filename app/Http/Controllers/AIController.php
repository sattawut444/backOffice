<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use GuzzleHttp\Promise;
use OpenAI;
use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Facades\Log;
use App\Models\Article;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Http;
use App\Models\Products;
use App\Models\ProductCoverImg;
use App\Models\FormProduct;
use App\Models\Products_Plans;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use App\Models\SetLine;



class AIController extends Controller
{
    public function scraper_page()
    {
        return view('ai.home');
    }

    public function post_scrape(Request $request)
    {
        try {
            if (!$request->expectsJson()) {
                return response()->json(['error' => 'Request must accept JSON'], 400);
            }

            $urls = array_filter($request->input('urls', []), function ($url) {
                return filter_var($url, FILTER_VALIDATE_URL) && strpos($url, "https://") === 0;
            });

            if (empty($urls)) {
                return response()->json(['error' => 'URL ไม่ถูกต้อง โปรดใช้ https:// เท่านั้น'], 400);
            }

            // ✅ ตรวจสอบว่า API Key ของ OpenAI ถูกต้อง
            $apiKey = env('OPENAI_API_KEY');
            if (!$apiKey) {
                return response()->json(['error' => 'API Key ของ OpenAI ไม่ถูกต้อง'], 500);
            }

            $openai = OpenAI::client($apiKey); // ✅ แก้ไขให้ใช้ OpenAI::client()

            $client = new Client();
            $promises = [];

            // 🔹 ใช้ Guzzle Async Requests เพื่อดึงข้อมูลพร้อมกัน
            foreach ($urls as $url) {
                $promises[$url] = $client->getAsync($url, ['headers' => ['User-Agent' => 'Mozilla/5.0']]);
            }

            // ✅ ใช้ Promise\settle() ให้ถูกต้อง
            $responses = Promise\Utils::settle($promises)->wait();
            $articles = [];

            foreach ($responses as $url => $response) {
                if ($response['state'] !== 'fulfilled') {
                    Log::error("Scraper Error: " . $response['reason']->getMessage());
                    continue;
                }

                $html = $response['value']->getBody()->getContents();
                $crawler = new Crawler($html);

                $title = $crawler->filter('h1')->count() ? $crawler->filter('h1')->text() : "ไม่พบหัวข้อ";
                $description = $crawler->filter('meta[name="description"]')->count()
                    ? $crawler->filter('meta[name="description"]')->attr('content')
                    : "ไม่พบคำอธิบาย";

                $detail = array_map('trim', $crawler->filter('p')->each(fn($node) => $node->text()));
                $full_detail = implode("\n", array_filter($detail));

                // ✅ เช็คว่า `detail` ไม่ว่างเปล่าก่อนส่งให้ AI
                if (empty($full_detail)) {
                    continue;
                }

                //ทำ Slug โดยอ้างอิงจาก Title
                $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
                    'product_name' => $title
                ]);
                $slug = null;
                if ($response->successful()) {
                    $responseData = $response->json();
                    if (isset($responseData['product_params'])) {
                        $slug = $responseData['product_params'];
                    } else {
                        return response()->json(['message' => 'Slug key not found in API response'], 500);
                    }
                } else {
                    return response()->json(['message' => 'Failed to generate slug', 'error' => $response->body()], 500);
                }

                //User ที่ดึงบทความนี้
                $HomeController = new HomeController();
                $auth = $HomeController->get_auth();
                $user_id = $auth->id;

                // ✅ เตรียมข้อความสำหรับ Batch Request ไปยัง OpenAI
                $articles[] = [
                    'url' => $url,
                    'title' => $title,
                    'slug' => $slug,
                    'description' => $description,
                    'detail' => $full_detail,
                    'created_by' => $user_id,
                ];
            }

            if (empty($articles)) {
                return response()->json(['error' => 'ไม่พบเนื้อหาที่สามารถส่งให้ AI'], 400);
            }

            // 🔹 ใช้ OpenAI API แบบ Batch Request
            $prompts = array_map(fn($article) => [
                'role' => 'user',
                'content' => "ช่วยปรับข้อมูลนี้ให้อยู่ในรูปแบบบทความที่เหมาะสำหรับเว็บ" . $article['detail']
            ], $articles);

            $aiResponse = $openai->chat()->create([
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => 'คุณเป็นนักเขียนบทความสำหรับเว็บไซต์ท่องเที่ยว'],
                    ...$prompts
                ],
                'temperature' => 0.7
            ]);

            if (!isset($aiResponse['choices']) || empty($aiResponse['choices'])) {
                return response()->json(['error' => 'OpenAI API ไม่ตอบกลับ'], 500);
            }

            $formatted_detail = array_map(fn($choice) => $choice['message']['content'] ?? "ไม่สามารถสร้างบทความได้", $aiResponse['choices']);

            // 🔹 บันทึกข้อมูลลงฐานข้อมูลพร้อมกัน
            foreach ($articles as $index => $article) {
                $articleModel = new Article();
                $articleModel->title = $article['title'];
                $articleModel->description = $article['description'];
                $articleModel->slug = $article['slug'];
                $articleModel->detail = $formatted_detail[$index] ?? $article['detail'];
                $articleModel->source_url = $article['url'];
                $articleModel->created_by = $article['created_by'];
                $articleModel->save();

                $results[] = [
                    'url' => $article['url'],
                    'title' => $article['title'],
                    'slug' => $article['slug'],
                    'description' => $article['description'],
                    'detail' => $formatted_detail[$index] ?? $article['detail'],
                    'created_by' => $article['created_by'],
                ];
            }

            return response()->json(['success' => true, 'data' => $results]);

        } catch (\Exception $e) {
            Log::error("Internal Server Error: " . $e->getMessage());
            return response()->json(['error' => 'เกิดข้อผิดพลาดภายในเซิร์ฟเวอร์'], 500);
        }
    }

    public function package_chat_dachboard(Request $request)
    {
        $search = $request->search;
        $source = $request->source;

        $PackageChat = Products::query();

        $PackageChat = $PackageChat->where('source', 'package_chat');
        if ($search != null) {
            $PackageChat = $PackageChat->where('product_name', 'like', '%' . $search . '%');
        }
        $count = $PackageChat->count();

        $user = Auth::user();

        $PackageChat = $PackageChat->paginate(20);
        return view('ai.package_chat.dashboard', compact('PackageChat','count','search', 'source','user'));
    }

    public function add_package_chat()
    {
        $type_form = FormProduct::all();
        return view('ai.package_chat.add', compact('type_form'));
    }

    public function post_add_package_chat(Request $request){
        $request->validate([
            'package_name' => 'required|string|max:255|unique:products,product_name',
            'package_description' => 'required|string',
            'package_price' => 'required|numeric|min:0',
            'package_duration' => 'required|integer',
            'cover.*' => 'nullable|file|mimes:webp|max:2048', // อนุญาตเฉพาะ .webp และขนาดไม่เกิน 2MB
        ]);

        $userId = auth()->id();


        // 📌 1. ขอ Slug จาก API
        $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
            'product_name' => $request->package_name
        ]);

        if (!$response->successful()) {
            return response()->json(['message' => 'Failed to generate slug', 'error' => $response->body()], 500);
        }

        $responseData = $response->json();
        $slug = $responseData['product_params'] ?? null;

        if (!$slug) {
            return response()->json(['message' => 'Slug key not found in API response'], 500);
        }

        // 📌 2. บันทึกข้อมูลแพ็กเกจลงฐานข้อมูล
        $product = new Products();
        $product->product_name = $request->package_name;
        $product->product_params = $slug;
        $product->desciption_name = $request->package_description;
        $product->type_form_linktivity = $request->type_form;
        $product->source = 'package_chat';
        $product->user_id_created = $userId;
        $product->user_id_update = $userId;
        $product->save();

        // 📌 3. บันทึกข้อมูลแผนราคา
        $product_plan = new Products_Plans();
        $product_plan->products_id = $product->products_id; // ใช้ `$product->id` แทน `products_id`
        $product_plan->day = $request->package_duration;
        $product_plan->initial_price = $request->package_price; // ใช้ package_price แทน initial_price
        $product_plan->save();

        // 📌 4. อัปโหลดรูปภาพไปที่ `public/uploads/img/coverimg`
        if ($request->hasFile('cover')) {
            foreach ($request->file('cover') as $file) {
                if ($file->isValid()) {
                    // ตรวจสอบและสร้างโฟลเดอร์หากไม่มี
                    $destinationPath = public_path('uploads/img/coverimg/');
                    if (!File::exists($destinationPath)) {
                        File::makeDirectory($destinationPath, 0755, true);
                    }

                    // ตั้งชื่อไฟล์ใหม่เพื่อป้องกันชื่อซ้ำ
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $file->move($destinationPath, $filename);
                    $imagePath = 'uploads/img/coverimg/' . $filename;

                    // บันทึกข้อมูลรูปภาพลงฐานข้อมูล
                    $products_desciptionimg = new ProductCoverImg();
                    $products_desciptionimg->products_id = $product->products_id;
                    $products_desciptionimg->url_img = $imagePath;
                    $products_desciptionimg->save();
                }
            }
        }

        return response()->json(['message' => 'บันทึกข้อมูลสำเร็จ!', 'product' => $product], 200);
    }

    public function editpackage_chat($id){
        $type_form = FormProduct::all();
        $package = Products::find($id);

        $product_plan = Products_Plans::where('products_id', $id)->get();
        $product_cover_img = ProductCoverImg::where('products_id', $id)->get();

        return view('ai.package_chat.edit', compact('package','type_form','product_plan','product_cover_img'));
    }

    public function post_edit_package_chat(Request $request){
        $products_id = $request->package_id;

        $validatedData = $request->validate([
            'package_name' => 'required|unique:products,product_name,' . $products_id . ',products_id',  // ยกเว้น ID ปัจจุบัน
        ]);

        $userId = auth()->id();


        // 📌 1. ขอ Slug จาก API
        $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
            'product_name' => $request->package_name
        ]);

        if (!$response->successful()) {
            return response()->json(['message' => 'Failed to generate slug', 'error' => $response->body()], 500);
        }

        $responseData = $response->json();
        $slug = $responseData['product_params'] ?? null;

        if (!$slug) {
            return response()->json(['message' => 'Slug key not found in API response'], 500);
        }

        // 📌 2. บันทึกข้อมูลแพ็กเกจลงฐานข้อมูล
        $product = Products::find($products_id);
        $product->product_name = $request->package_name;
        $product->product_params = $slug;
        $product->desciption_name = $request->package_description;
        $product->type_form_linktivity = $request->type_form;
        $product->source = 'package_chat';
        $product->user_id_created = $userId;
        $product->user_id_update = $userId;
        $product->save();

        $product_plan = Products_Plans::where('products_id', $products_id)->first();
        $product_plan->products_id = $product->products_id; // ใช้ `$product->id` แทน `products_id`
        $product_plan->day = $request->package_duration;
        $product_plan->initial_price = $request->package_price; // ใช้ package_price แทน initial_price
        $product_plan->save();

        if ($request->hasFile('cover')) {
            // ลบรูปภาพเก่าที่ไม่ต้องการ
            $existingImages = ProductCoverImg::where('products_id', $products_id)->get();
            foreach ($existingImages as $image) {
                // ลบไฟล์จาก storage
                Storage::delete('public/' . $image->url_img);
                $image->delete(); // ลบข้อมูลในฐานข้อมูล
            }

            // 📌 4. อัปโหลดรูปใหม่
            foreach ($request->file('cover') as $file) {
                if ($file->isValid()) {
                    $imagePath = $file->store('img/coverimg', 'public'); // เก็บไฟล์ใน storage
                    $imagePath = str_replace('img/coverimg/', '/storage/img/coverimg/', $imagePath);

                    // สร้าง record ใหม่ใน ProductCoverImg
                    $productCoverImg = new ProductCoverImg();
                    $productCoverImg->products_id = $product->products_id;
                    $productCoverImg->url_img = $imagePath;
                    $productCoverImg->save();
                }
            }
        }

    }

    public function remove_package_chat_image(Request $request)
    {
        // ดึงข้อมูลจากคำขอ
        $product_cover_img_id = $request->product_cover_img_id;
        $image_path = $request->image_path;

        // ลบไฟล์ใน storage
        Storage::delete('public/' . $image_path);

        // ลบข้อมูลในฐานข้อมูล
        $image = ProductCoverImg::find($product_cover_img_id);
        if ($image) {
            $image->delete(); // ลบข้อมูลในตาราง ProductCoverImg
            return response()->json(['message' => 'ลบรูปภาพสำเร็จ']);
        }

        return response()->json(['message' => 'ไม่พบรูปภาพที่ต้องการลบ'], 400);
    }

    public function setline(Request $request){
        $setline = SetLine::find(1);


       return view('ai.setline.home',compact('setline'));
    }

    public function post_add_setline(Request $request){
        $request->validate([
            'channel_data' => 'required|string',
            'channel_access_token' => 'required|string',
            'content_data' => 'required|string',
        ]);


        $userId = auth()->id();

        $set_line_id = $request->set_line_id;

        if($set_line_id == 0){
            $setline = new SetLine();
            $setline->channel_data = $request->channel_data;
            $setline->channel_access_token = $request->channel_access_token;
            $setline->content_data = $request->content_data;
            $setline->user_id_created = $userId;
            $setline->user_id_update = $userId;
            $setline->save();
        }else{
            $setline = SetLine::find($set_line_id);
            $setline->channel_data = $request->channel_data;
            $setline->channel_access_token = $request->channel_access_token;
            $setline->content_data = $request->content_data;
            $setline->user_id_update = $userId;
            $setline->save();
        }

        return response()->json(['message' => 'บันทึกข้อมูลสำเร็จ!'], 200);
    }

    public function product_data_dashboard(Request $request){
        $search = $request->search;

        // เริ่มต้นการค้นหาด้วยเงื่อนไขอื่น ๆ
        $query = Products::where('status', 1)
                        ->where('status_confirm', 1);

        // ถ้ามีคำค้น $search, เพิ่มเงื่อนไขการค้นหาชื่อสินค้าด้วย 'like'
        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // ดึงข้อมูลสินค้าพร้อมกับแบ่งหน้า
        $product = $query->paginate(10);

        // นับจำนวนสินค้าทั้งหมดที่ตรงกับเงื่อนไข
        $count = $query->count();  // ใช้ตัวแปร $query เพื่อให้ตรงกับเงื่อนไขเดียวกัน

        // ทำการแปลงข้อมูลถ้าจำเป็น
        foreach($product as $item){
            if($item->source != 'airalo' && $item->source != 'vacay'){
                if($item->data_chat == null){
                    $item->data_chat = strip_tags($item->description_name);  // แก้ไขการใช้ == ให้เป็น =
                }
            }
        }

        return view('ai.product_data.dachboard' ,compact('search','product', 'count'));
    }

    public function edit_product_data($id, Request $request){
        $product = Products::find($id);
        if($product->data_chat == null){
            $product->data_chat = strip_tags($product->desciption_name);  // แก้ไขการใช้ == ให้เป็น =
            $product->data_chat = str_replace('&nbsp;', ' ', $product->data_chat);
            $product->data_chat = str_replace('&ndash;', '-', $product->data_chat);


        }

        return view('ai.product_data.edit' ,compact('product'));
    }

    public function post_edit_product_data(Request $request)
{
    // รับข้อมูลจากคำขอ
    $productId = $request->input('products_id'); // รับ products_id
    $detail = $request->input('detail'); // รับข้อมูลรายละเอียดสินค้า

    // ค้นหาสินค้าจากฐานข้อมูลโดยใช้ products_id
    $product = Products::find($productId);

    // ตรวจสอบว่าสินค้าในฐานข้อมูลมีหรือไม่
    if (!$product) {
        return response()->json(['message' => 'ไม่พบข้อมูลสินค้านี้'], 404);
    }

    // อัปเดตข้อมูลสินค้า
    $product->data_chat = $detail;
    $product->save();

    // ส่งการตอบกลับเมื่ออัปเดตสำเร็จ
    return response()->json(['message' => 'ข้อมูลสินค้าถูกบันทึกสำเร็จ'], 200);
}


}
