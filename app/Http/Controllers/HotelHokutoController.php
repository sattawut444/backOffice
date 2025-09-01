<?php

namespace App\Http\Controllers;

use App\Models\Attraction;
use App\Models\AttractionList;
use App\Models\AttractionImg;
use App\Models\Hotel;
use App\Models\HotelCategory;
use App\Models\HotelType;
use App\Models\HotelPlans;
use App\Models\HokutoPackage;
use App\Models\HokutoPackageList;
use App\Models\HokutoPackageImg;
use App\Models\Partner;
use App\Models\ProductType;
use App\Models\GroupProduct;
use App\Models\FormProduct;
use App\Models\MainCategories;
use App\Models\MainSubCategories1;
use App\Models\MainSubCategories2;
use App\Models\MainSubCategories3;
use App\Models\MainSubCategories4;
use App\Models\GlobalModel;
use App\Models\CurrencyUob;
use App\Models\Products;
use App\Models\Products_Plans;
use App\Models\ProductsTage;
use App\Models\Tags;
use App\Models\ListProducts;
use App\Models\ProductsMainCategories;
use App\Models\ProductsMainSubCategories1;
use App\Models\ProductsMainSubCategories2;
use App\Models\ProductsMainSubCategories3;
use App\Models\ProductsMainSubCategories4;
use App\Models\ProductCoverImg;
use App\Models\ProductsDesciptionimg;
use App\Models\ProductsHighlightimg;
use App\Models\ProductsAboutus;
use App\Models\ProductsSpecialOffer;
use App\Models\ProductsVoucherNote;
use App\Models\ProductsContact;
use App\Models\ProductPlansImg;
use App\Models\UsersHotel;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class HotelHokutoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function hotel_hokuto_dashboard()
    {
        $search = request('search');

        $query = Hotel::query()->where('status_addproduct', 0)->where('category', 'hotels');

        if ($search) {
            $query->where('name', 'like', "%{$search}%"); // adjust field as needed
        }

        $hotel_hokuto = $query->paginate(20);
        $count = $hotel_hokuto->total(); // total from paginator

        return view('product.hotel.hotel_hakuto_dashboard', compact('hotel_hokuto', 'count', 'search'));
    }

    public function add_hotel_hokuto($id,Request $request)
    {

        $hotel_hokuto_id = $request->id;
        $product = Hotel::where('id', '=', $id)->get();
        $hotel_category = HotelCategory::all();
        $hotel_type = HotelType::all();
        $hotel_plans = HotelPlans::where('hotel_id', '=', $id)->get();
        foreach ($hotel_plans as $plan) {
            $type = HotelType::where('id', '=', $plan->type)->get();
            $plan->type = $type[0]->name;
        }
        $currency_uob = CurrencyUob::find(2);

        $product_plan = HotelPlans::where('id', '=', $id)->get();
        $countries = explode(',', $product[0]->supported_countries);
        $GlobalModel = new GlobalModel();

        // ดึงข้อมูล tags ที่เชื่อมโยงกับ products
        $products_tage = DB::table('products_tage')
            ->join('tags', 'tags.tags_id', '=', 'products_tage.tags_id')
            ->where('products_tage.products_id', $id)
            ->pluck('tags.name'); // ดึงชื่อ tag แทน

        $currency_uob = CurrencyUob::find(1);
        $groupproduct = GroupProduct::all();
        $type_form = FormProduct::all();

    $product_type = ProductType::where('partner_id', 7)->get();


    return view('product.hotel.hotel_hakuto_add', compact(
        'hotel_hokuto_id', 'product_type', 'product', 'product_plan',
        'countries', 'GlobalModel', 'products_tage', 'currency_uob', 'groupproduct', 'type_form',
        'hotel_category', 'hotel_type', 'hotel_plans', 'currency_uob'
    ));
}

public function post_hotel_hakuto_add(Request $request)
{
    $userId = auth()->id();
    $validatedData = $request->validate([
        'product_name' => 'required|unique:products,product_name',  // เพิ่มการตรวจสอบไม่ให้ชื่อซ้ำ
    ], [
        'product_name.unique' => 'ชื่อสินค้านี้มีอยู่ในระบบแล้ว',  // ข้อความเมื่อชื่อซ้ำ
    ]);

    try {
        // ส่งคำขอ HTTP เพื่อสร้าง slug
        $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
            'product_name' => $request->product_name
        ]);

        $slug = null;

        // ตรวจสอบการตอบกลับจาก API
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

        $GlobalModel = new GlobalModel();

        $id_api = $request->id_api;
        $product_name = $request->product_name;
        $product_params = $slug;
        $product_type_id = $request->product_type_name;
        $type_form = $request->type_form;
        $promotion_start_date = $request->promotion_start_date;
        $promotion_start_time = $request->promotion_start_time;
        $promotion_end_date = $request->promotion_end_date;
        $promotion_end_time = $request->promotion_end_time;
        $desciption_name = $request->desciption_text;
        $coverimg = $request->file('coverimg');
        $plans = json_decode($request->input('plans'), true);

        $product = new Products();
        $product->id_api = $id_api;
        $product->product_name = $product_name;
        $product->product_params = $product_params;
        $product->product_type_id = $product_type_id;
        $product->type_form_linktivity = $type_form;
        $product->promotion_start_date = $promotion_start_date;
        $product->promotion_start_time = $promotion_start_time;
        $product->promotion_end_date = $promotion_end_date;
        $product->promotion_end_time = $promotion_end_time;
        $product->desciption_name = $desciption_name;
        $product->status = 1;
        $product->status_vat = 1;
        $product->user_id_created = $userId;
        $product->source = "hotel_hokuto";

        if ($promotion_start_date != null && $promotion_start_time != null && $promotion_end_date != null && $promotion_end_time != null) {
            $product->promotion_state = 1;
        }

        $product_type = ProductType::find($product_type_id);
        $code = $product_type->short_type;
        $code_products = $GlobalModel->get_code_products($code);
        $product->code_products = $code_products;

        $product->save();

        $products_id = $product->products_id;

        $code_products = $code_products;
        $list_products = new ListProducts();
        $list_products->products_id = $product->products_id;
        $list_products->products_plans_id = 0;
        $list_products->name_product = $product_name;
        $list_products->code_products = $code_products;
        $list_products->code_products_plans = 0;
        $list_products->status = 1;
        $list_products->save();

        if ($plans) {
            foreach ($plans as $plan) {
                $newPlan = new Products_Plans();
                $newPlan->products_id = $product->products_id;
                $newPlan->day = $plan['plans'];
                $newPlan->hotels_plans_id = $plan['hotel_plans_id'];
                $newPlan->name = $plan['plans_type'];
                $newPlan->initial_price = $plan['initial_price'];
                $newPlan->original_amount = $plan['original_amount'];
                $newPlan->flash_sale_price = $plan['flash_sale_price'];
                $newPlan->detail = $plan['plans_detail']; // เพิ่ม description จาก CKEditor
                $newPlan->save();

                $code_products_plans = $GlobalModel->get_code_products_plans($code_products);
                $list_products_plans = new ListProducts();
                $list_products_plans->products_id = $product->products_id;
                $list_products_plans->products_plans_id = $newPlan->products_plans_id;
                $list_products_plans->name_product = $plan['plans'] . " {" . $plan['plans_type'] . "}";
                $list_products_plans->code_products = $code_products;
                $list_products_plans->code_products_plans = $code_products_plans;
                $list_products_plans->status = 1;
                $list_products_plans->save();

                // จัดการรูปภาพสำหรับแต่ละ plan
                $planIndex = array_search($plan, $plans) + 1;
                $planImagesKey = 'plans_images_' . $planIndex;

                if ($request->hasFile($planImagesKey)) {
                    $planImages = $request->file($planImagesKey);
                    foreach ($planImages as $file) {
                        if ($file->isValid()) {
                            $filename = time() . '_' . $file->getClientOriginalName();
                            $path = $file->move(public_path('product_plans'), $filename);

                            $products_plans_img = new ProductPlansImg();
                            $products_plans_img->products_id = $product->products_id;
                            $products_plans_img->products_plans_id = $newPlan->products_plans_id;
                            $products_plans_img->url_img = '/' . 'product_plans/' . $filename;
                            $products_plans_img->save();
                        }
                    }
                }
            }
        }

        if ($request->hasFile('coverimg')) {
            foreach ($coverimg as $file) {
                if ($file->isValid()) {
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $path = $file->move(public_path('product_cover'), $filename);

                    $products_desciptionimg = new ProductCoverImg();
                    $products_desciptionimg->products_id = $product->products_id;
                    $products_desciptionimg->url_img = '/'.'product_cover/' . $filename;
                    $products_desciptionimg->save();
                }
            }
        }


        $hotel = Hotel::find($request->id_api);
        $hotel->status_addproduct = 1;
        $hotel->save();

        return response()->json(['message' => 'Form submitted successfully']);
    } catch (\Exception $e) {
        return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
    }
}

public function update_hotel_hokuto(Request $request)
{
    try {
        $hotel = Hotel::find($request->id);

        if (!$hotel) {
            return response()->json(['message' => 'Hotel not found'], 404);
        }

        // Update hotel data based on request
        $hotel->update($request->all());

        return response()->json(['message' => 'Hotel updated successfully']);
    } catch (\Exception $e) {
        return response()->json(['message' => 'An error occurred while updating the hotel.', 'error' => $e->getMessage()], 500);
    }
}

public function delete_hotel_hokuto($id)
{
    try {
        $hotel = Hotel::find($id);

        if (!$hotel) {
            return response()->json(['message' => 'Hotel not found'], 404);
        }

        $hotel->delete();

        return response()->json(['message' => 'Hotel deleted successfully']);
    } catch (\Exception $e) {
        return response()->json(['message' => 'An error occurred while deleting the hotel.', 'error' => $e->getMessage()], 500);
    }
}
public function addproductHotel(Request $request)
{
    $hotel_category = HotelCategory::all();
    $hotel_type = HotelType::all();
    $product_type = ProductType::all();
    $type_form = FormProduct::all();
    $hotel_plans = HotelPlans::all();
    $currency_uob = CurrencyUob::find(2);

    return view('product.hotel.addproductHotel', compact('hotel_category', 'hotel_type', 'product_type', 'type_form', 'hotel_plans', 'currency_uob'));
}
public function post_product_hotel_hakuto_add(Request $request)
{
    $userId = auth()->id();
    $validatedData = $request->validate([

        'product_name' => 'required|unique:products,product_name',  // เพิ่มการตรวจสอบไม่ให้ชื่อซ้ำ
    ], [
        'product_name.unique' => 'ชื่อสินค้านี้มีอยู่ในระบบแล้ว',  // ข้อความเมื่อชื่อซ้ำ
    ]);

    try {
        // ส่งคำขอ HTTP เพื่อสร้าง slug
        $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
            'product_name' => $request->product_name
        ]);

        $slug = null;

        // ตรวจสอบการตอบกลับจาก API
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

        $GlobalModel = new GlobalModel();

        $id_api = $request->id_api;
        $product_name = $request->product_name;
        $address = $request->address;
        $detail = $request->detail;
        $phone_number = $request->phone_number;
        $facilities = $request->facilities;
        $category = $request->category;
        $type = $request->type;
        $product_params = $slug;
        $product_type_id = $request->product_type_name;
        $type_form = $request->type_form;
        $promotion_start_date = $request->promotion_start_date;
        $promotion_start_time = $request->promotion_start_time;
        $promotion_end_date = $request->promotion_end_date;
        $promotion_end_time = $request->promotion_end_time;
        $desciption_name = $request->desciption_text;
        $coverimg = $request->file('coverimg');
        $plans = json_decode($request->input('plans'), true);



        $product = new Products();
        $product->id_api = $id_api;
        $product->product_name = $product_name;

        $product->product_params = $product_params;
        $product->product_type_id = $product_type_id;
        $product->type_form_linktivity = $type_form;
        $product->promotion_start_date = $promotion_start_date;
        $product->promotion_start_time = $promotion_start_time;
        $product->promotion_end_date = $promotion_end_date;
        $product->promotion_end_time = $promotion_end_time;
        $product->desciption_name = $desciption_name;
        $product->status = 1;
        $product->status_vat = 1;
        $product->user_id_created = $userId;
        $product->source = "hotel_hokuto";

        if ($promotion_start_date != null && $promotion_start_time != null && $promotion_end_date != null && $promotion_end_time != null) {
            $product->promotion_state = 1;
        }

        $codeType = 'HH';
        $product_type = ProductType::find($product_type_id);
        $code = $codeType . $product_type->short_type;
        $code_products = $GlobalModel->get_code_products($code);
        $product->code_products = $code_products;

        $product->save();

        $hotel = new Hotel();
        $hotel->product_name = $name;
        $hotel->address = $address;
        $hotel->detail = $detail;
        $hotel->phone_number = $phone_number;
        $hotel->facilities = $facilities;
        $hotel->category = $category;
        $hotel->type = $type;
        $hotel->status_vat = 1;
        $hotel->save();

        $products_id = $product->products_id;



        $code_products = $code_products;
        $list_products = new ListProducts();
        $list_products->products_id = $product->products_id;
        $list_products->products_plans_id = 0;
        $list_products->name_product = $product_name;
        $list_products->code_products = $code_products;
        $list_products->code_products_plans = 0;
        $list_products->status = 1;
        $list_products->save();

        if ($plans) {
            foreach ($plans as $plan) {
                $newPlan = new Products_Plans();
                $newPlan->products_id = $product->products_id;
                $newPlan->day = $plan['plans'];
                $newPlan->hotels_plans_id = $plan['hotels_plans_id'];
                $newPlan->name = $plan['plans_type_ad'];
                $newPlan->category = $plan['category'];
                $newPlan->initial_price = $plan['initial_price_ad'];
                $newPlan->price = $plan['price_ad'];
                $newPlan->flash_sale_price = $plan['flash_sale_price_ad'];
                $newPlan->save();
            }
        }



        if ($request->hasFile('coverimg')) {
            foreach ($coverimg as $file) {
                if ($file->isValid()) {
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $path = $file->move(public_path('product_cover'), $filename);

                    $products_desciptionimg = new ProductCoverImg();
                    $products_desciptionimg->products_id = $product->products_id;
                    $products_desciptionimg->url_img = 'product_cover/' . $filename;
                    $products_desciptionimg->save();
                }
            }
        }

        return response()->json(['message' => 'Form submitted successfully']);
    } catch (\Exception $e) {
        return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
    }
}

public function post_productHotel(Request $request)
{
    $userId = auth()->id();
    $validatedData = $request->validate([
        'product_name' => 'required|unique:products,product_name',  // เพิ่มการตรวจสอบไม่ให้ชื่อซ้ำ
    ], [
        'product_name.unique' => 'ชื่อสินค้านี้มีอยู่ในระบบแล้ว',  // ข้อความเมื่อชื่อซ้ำ
    ]);

    try {
        // ส่งคำขอ HTTP เพื่อสร้าง slug
        $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
            'product_name' => $request->product_name
        ]);

        $slug = null;

        // ตรวจสอบการตอบกลับจาก API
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

        $GlobalModel = new GlobalModel();

        $product_name = $request->product_name;
        $address = $request->address;
        $detail = $request->detail;
        $phone_number = $request->phone_number;
        $facilities = $request->facilities;
        $category = $request->category;
        $type = $request->type;
        $product_params = $slug;
        $product_type_id = $request->product_type_name;
        $type_form = $request->type_form;
        $coverimg = $request->file('coverimg');
        $plans = json_decode($request->input('planArray'), true);

        $product = new Products();
        $product->product_name = $product_name;

        $product->product_params = $product_params;
        $product->product_type_id = $product_type_id;
        $product->type_form_linktivity = $type_form;
        $product->status = 1;
        $product->status_vat = 1;
        $product->user_id_created = $userId;
        $product->source = "hotel_hakuto";

        $hotel = new Hotel();
        $hotel->name = $product_name;
        $hotel->address = $address;
        $hotel->detail = $detail;
        $hotel->phone_number = $phone_number;
        $hotel->facilities = $facilities;
        $hotel->category = $category;
        $hotel->type = $type;

        $hotel->save();

        $codeType = 'HH';
        $product_type = ProductType::find($product_type_id);
        $code = $codeType . $product_type->short_type;
        $code_products = $GlobalModel->get_code_products($code);
        $product->code_products = $code_products;

        $product->save();

        $list_products = new ListProducts();
        $list_products->products_id = $product->products_id;
        $list_products->products_plans_id = 0;
        $list_products->name_product = $product_name;
        $list_products->code_products = $code_products;
        $list_products->code_products_plans = 0;
        $list_products->status = 1;
        $list_products->save();

        if ($plans) {
            foreach ($plans as $plan) {
                $newPlan = new Products_Plans();
                $newPlan->products_id = $product->products_id;
                $newPlan->day = $plan['plans'];
                $newPlan->hotels_plans_id = $plan['hotels_plans_id'];
                $newPlan->name = $plan['plans_type_ad'];
                $newPlan->category = $plan['category'];
                $newPlan->initial_price = $plan['initial_price_ad'];
                $newPlan->price = $plan['price_ad'];
                $newPlan->flash_sale_price = $plan['flash_sale_price_ad'];
                $newPlan->save();
            }
        }

        if ($request->hasFile('coverimg')) {
            foreach ($coverimg as $file) {
                if ($file->isValid()) {
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $path = $file->move(public_path('product_cover'), $filename);

                    $products_desciptionimg = new ProductCoverImg();
                    $products_desciptionimg->products_id = $product->products_id;
                    $products_desciptionimg->url_img = 'product_cover/' . $filename;
                    $products_desciptionimg->save();
                }
            }
        }

        return response()->json(['message' => 'Form submitted successfully']);
    } catch (\Exception $e) {
        return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
    }
}

public function post_hotel_hakuto_edit(Request $request)
{
    $userId = auth()->id();
    $products_id = $request->products_id;

    // Debug: Log the request data
    \Log::info('Edit Product Request Data:', [
        'products_id' => $request->products_id,
        'product_name' => $request->product_name,
        'all_data' => $request->all()
    ]);

            // Check if products_id exists and is valid
    try {
        // ส่งคำขอ HTTP เพื่อสร้าง slug
        $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
            'product_name' => $request->product_name
        ]);

        $slug = null;

        // ตรวจสอบการตอบกลับจาก API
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

        $GlobalModel = new GlobalModel();

        $id_api = $request->id_api;
        $product_name = $request->product_name;
        $product_params = $slug;
        $product_type_id = $request->product_type_name;
        $type_form = $request->type_form;
        $promotion_start_date = $request->promotion_start_date;
        $promotion_start_time = $request->promotion_start_time;
        $promotion_end_date = $request->promotion_end_date;
        $promotion_end_time = $request->promotion_end_time;
        $desciption_name = $request->desciption_text;
        $coverimg = $request->file('coverimg');
        $plans = json_decode($request->input('plans'), true);
        $deletedCoverImageIds = json_decode($request->input('deletedCoverImageIds'), true);
        $deletedPlanImageIds = json_decode($request->input('deletedPlanImageIds'), true);
        $imageOrderData = json_decode($request->input('image_order'), true);


                                // Update product
        $product = Products::find($products_id);


        // Check if product name is actually changed
        if ($product->product_name !== $product_name) {
            // Check if new name already exists
            $existingProduct = Products::where('product_name', $product_name)
                ->where('products_id', '!=', $products_id)
                ->first();

            if ($existingProduct) {
                \Log::warning('Duplicate product name found:', [
                    'new_name' => $product_name,
                    'existing_product_id' => $existingProduct->products_id
                ]);
                return response()->json(['message' => 'ชื่อสินค้านี้มีอยู่ในระบบแล้ว'], 422);
            }
        } else {
            // If name is not changed, we can proceed without checking for duplicates
            \Log::info('Product name not changed, proceeding with update');
        }

        $product->id_api = $id_api;
        $product->product_name = $product_name;
        $product->product_params = $product_params;
        $product->product_type_id = $product_type_id;
        $product->type_form_linktivity = $type_form;
        $product->promotion_start_date = $promotion_start_date;
        $product->promotion_start_time = $promotion_start_time;
        $product->promotion_end_date = $promotion_end_date;
        $product->promotion_end_time = $promotion_end_time;
        $product->desciption_name = $desciption_name;
        // $product->user_id_updated = $userId;
        $product->updated_at = now();

        if ($promotion_start_date != null && $promotion_start_time != null && $promotion_end_date != null && $promotion_end_time != null) {
            $product->promotion_state = 1;
        } else {
            $product->promotion_state = 0;
        }

        $product->save();

        // Update plans
        if ($plans) {
            foreach ($plans as $plan) {
                $existingPlan = Products_Plans::where('products_plans_id', $plan['hotel_plans_id'])->first();
                if ($existingPlan) {
                    $existingPlan->day = $plan['plans'];
                    $existingPlan->name = $plan['plans_type'];
                    $existingPlan->price = $plan['price'];
                    $existingPlan->flash_sale_price = $plan['flash_sale_price'];
                    $existingPlan->detail = $plan['plans_detail']; // เปลี่ยนจาก description เป็น detail
                    $existingPlan->status = $plan['status'] ?? 1; // เพิ่มการอัปเดตสถานะ
                    $existingPlan->save();
                }
            }
        }

                // Handle cover images
        if ($request->hasFile('coverimg')) {
            foreach ($coverimg as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->move(public_path('product_cover'), $filename);

                $productCoverImg = new ProductCoverImg();
                $productCoverImg->products_id = $products_id;
                $productCoverImg->url_img = '/'.'product_cover/' . $filename;
                $productCoverImg->save();
            }
        }

                // Handle plans images
        if ($plans) {
            foreach ($plans as $index => $plan) {
                $planIndex = $index + 1;
                $planImagesKey = 'plans_images_' . $planIndex;

                if ($request->hasFile($planImagesKey)) {
                    $files = $request->file($planImagesKey);

                    // Get current max order for this plan
                    $maxOrder = ProductPlansImg::where('products_plans_id', $plan['hotel_plans_id'])
                        ->max('number') ?? 0;

                    foreach ($files as $index => $file) {
                        $filename = time() . '_' . $file->getClientOriginalName();
                        $path = $file->move(public_path('product_plans'), $filename);

                        $productPlanImg = new ProductPlansImg();
                        $productPlanImg->products_id = $products_id;
                        $productPlanImg->products_plans_id = $plan['hotel_plans_id'];
                        $productPlanImg->url_img = '/'.'product_plans/' . $filename;
                        $productPlanImg->number = $maxOrder + $index + 1;
                        $productPlanImg->save();
                    }
                }
            }
        }

        // Delete cover images
        if ($deletedCoverImageIds) {
            foreach ($deletedCoverImageIds as $imageId) {
                $coverImage = ProductCoverImg::find($imageId);
                if ($coverImage) {
                    $filePath = public_path($coverImage->url_img);
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                    $coverImage->delete();
                }
            }
        }

        // Delete plan images
        if ($deletedPlanImageIds) {
            foreach ($deletedPlanImageIds as $imageId) {
                $planImage = ProductPlansImg::find($imageId);
                if ($planImage) {
                    $filePath = public_path($planImage->url_img);
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                    $planImage->delete();
                }
            }
        }

        // Update image order
        if ($imageOrderData) {
            foreach ($imageOrderData as $planData) {
                if (isset($planData['images']) && is_array($planData['images'])) {
                    foreach ($planData['images'] as $imageData) {
                        if (isset($imageData['image_id']) && isset($imageData['order'])) {
                            $planImage = ProductPlansImg::find($imageData['image_id']);
                            if ($planImage) {
                                $planImage->number = $imageData['order'];
                                $planImage->save();
                            }
                        }
                    }
                }
            }
        }

        return response()->json(['message' => 'Product updated successfully']);

    } catch (\Illuminate\Validation\ValidationException $e) {
        Log::error('Validation error updating product: ' . $e->getMessage());
        return response()->json([
            'message' => 'ข้อมูลไม่ถูกต้อง',
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        Log::error('Error updating product: ' . $e->getMessage());
        return response()->json(['message' => 'เกิดข้อผิดพลาดในการอัปเดตข้อมูลสินค้า', 'error' => $e->getMessage()], 500);
    }
}
public function attraction_dashboard(Request $request)
{
    $attraction = Attraction::query();
    $user = Auth::user();
    $search = $request->search;
        if (!is_null($search)) {
            $attraction->where('attraction_name', 'LIKE', "%{$search}%"); // ใช้ LIKE เพื่อค้นหาคำที่ใกล้เคียง
        }
        $attraction = $attraction->paginate(20);

    return view('attraction.dashboard', compact('attraction', 'search', 'user'));
}

public function attraction_add()
{
    $attraction = Attraction::all();
    $attraction_list = AttractionList::all();
    $usershotel = UsersHotel::where('type', 2)->get();
    $type_form = FormProduct::all();
    $GlobalModel = new GlobalModel();

    // Get the next available attraction_id for id_api
    $latestAttraction = Attraction::orderBy('attraction_id', 'desc')->first();
    $attraction_id = $latestAttraction ? $latestAttraction->attraction_id + 1 : 1;

    // Get the latest product for id_api (send as array like airalo)
    $product = Products::where('source', 'attraction')->orderBy('created_at', 'desc')->get();

    return view('attraction.add', compact('attraction', 'attraction_list', 'usershotel', 'product', 'type_form', 'attraction_id'));
}

public function post_attraction_add(Request $request)
{
    try {
        // Validate the request data
        $validatedData = $request->validate([
            'attraction_name' => 'required|string|unique:attraction,attraction_name|max:255',
            'type_form' => 'required|integer',
            'attraction_detail' => 'nullable|string',
            'attraction_price' => 'required|numeric|min:0',
            'attraction_original_price' => 'nullable|numeric|min:0',

            'location' => 'nullable|string|max:255',
            'usage_limit' => 'required|integer|min:1',
            'attraction_url_img' => 'required|file|mimes:webp|max:2048',
            'id_api' => 'required|numeric|min:1',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string|max:255',
            'items.*.description' => 'nullable|string',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.image' => 'required|file|mimes:webp|max:2048',
        ], [
            'attraction_name.required' => 'กรุณากรอกชื่อแพ็คเกจ',
            'attraction_name.unique' => 'ชื่อแพ็คเกจนี้มีอยู่ในระบบแล้ว กรุณาใช้ชื่ออื่น',
            'attraction_name.max' => 'ชื่อแพ็คเกจต้องไม่เกิน 255 ตัวอักษร',
            'attraction_price.required' => 'กรุณากรอกราคาแพ็คเกจ',
            'attraction_price.numeric' => 'ราคาแพ็คเกจต้องเป็นตัวเลข',
            'attraction_price.min' => 'ราคาแพ็คเกจต้องไม่น้อยกว่า 0',
            'attraction_original_price.numeric' => 'ราคาเดิมต้องเป็นตัวเลข',
            'attraction_original_price.min' => 'ราคาเดิมต้องไม่น้อยกว่า 0',
            'end_date.after_or_equal' => 'วันที่สิ้นสุดต้องไม่เร็วกว่าวันที่เริ่มต้น',
            'location.max' => 'สถานที่ต้องไม่เกิน 255 ตัวอักษร',
            'usage_limit.integer' => 'จำนวนการใช้งานต้องเป็นตัวเลขเต็ม',
            'usage_limit.min' => 'จำนวนการใช้งานต้องไม่น้อยกว่า 1',
            'attraction_url_img.required' => 'กรุณาอัปโหลดรูปภาพปกสินค้า',
            'attraction_url_img.file' => 'ไฟล์รูปภาพไม่ถูกต้อง',
            'attraction_url_img.mimes' => 'รองรับเฉพาะไฟล์ webp',
            'attraction_url_img.max' => 'ขนาดไฟล์รูปภาพต้องไม่เกิน 2MB',
            'id_api.required' => 'กรุณาระบุ ID API',
            'id_api.numeric' => 'ID API ต้องเป็นตัวเลข',
            'id_api.min' => 'ID API ต้องไม่น้อยกว่า 1',
            'items.required' => 'กรุณาเพิ่มรายการสินค้าอย่างน้อย 1 รายการ',
            'items.min' => 'กรุณาเพิ่มรายการสินค้าอย่างน้อย 1 รายการ',
            'items.*.name.required' => 'กรุณากรอกชื่อสินค้า',
            'items.*.price.required' => 'กรุณากรอกราคาสินค้า',
            'items.*.price.numeric' => 'ราคาสินค้าต้องเป็นตัวเลข',
            'items.*.price.min' => 'ราคาสินค้าต้องไม่น้อยกว่า 0',
            'items.*.quantity.required' => 'กรุณากรอกจำนวนสินค้า',
            'items.*.quantity.integer' => 'จำนวนสินค้าต้องเป็นตัวเลขเต็ม',
            'items.*.quantity.min' => 'จำนวนสินค้าต้องไม่น้อยกว่า 1',
            'items.*.image.required' => 'กรุณาอัปโหลดรูปภาพสินค้า',
            'items.*.image.file' => 'ไฟล์รูปภาพสินค้าไม่ถูกต้อง',
            'items.*.image.mimes' => 'รองรับเฉพาะไฟล์ webp สำหรับรูปภาพสินค้า',
            'items.*.image.max' => 'ขนาดไฟล์รูปภาพสินค้าต้องไม่เกิน 2MB',
        ]);
        // Start database transaction
        DB::beginTransaction();
        try {
            $GlobalModel = new GlobalModel();
            $id_api = $request->id_api;

            // Check if attraction_id already exists
            $existingAttraction = Attraction::find($id_api);
            if ($existingAttraction) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID API นี้มีอยู่ในระบบแล้ว กรุณาลองใหม่'
                ], 422);
            }
            // Generate slug for product
            $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
                'product_name' => $validatedData['attraction_name']
            ]);
            $slug = null;
            if ($response->successful()) {
                $responseData = $response->json();
                if (isset($responseData['product_params'])) {
                    $slug = $responseData['product_params'];
                }
            }
            // Generate product code using ProductType
            $product_type = ProductType::find(18);
            $code = "PG" . $product_type->short_type;
            $code_products = $GlobalModel->get_code_products($code);

            // Create new Products record
            $product = new Products();
            $product->id_api = $id_api;
            $product->product_params = $slug;
            $product->product_type_id = 18; // Package type
            $product->product_name = $validatedData['attraction_name'];
            $product->desciption_name = $validatedData['attraction_detail'] ?? null;
            $product->type_form_linktivity = $validatedData['type_form'];
            $product->code_products = $code_products;

            $product->user_id_created = auth()->id();
            $product->status = 1; // Default to active
            $product->status_vat = 1;
            $product->source = "attraction";
            $product->created_at = now();
            $product->updated_at = now();
            $product->save();

            // Create ListProducts record
            $code_products = $code_products;
            $list_products = new ListProducts();
            $list_products->products_id = $product->products_id;
            $list_products->products_plans_id = 0;
            $list_products->name_product = $validatedData['attraction_name'];
            $list_products->code_products = $code_products;
            $list_products->code_products_plans = 0;
            $list_products->status = 1;
            $list_products->save();


            // Verify that code_products was saved
            $product->refresh(); // Reload from database
            Log::info('Product saved with code_products', [
                'products_id' => $product->products_id,
                'code_products' => $product->code_products,
                'product_name' => $product->product_name
            ]);
            // Create Products_Plans record
            $products_plans = new Products_Plans();
            $products_plans->products_id = $product->products_id;
            $products_plans->name = $validatedData['attraction_name'];
            $products_plans->day = $validatedData['attraction_name'];
            $products_plans->initial_price = $validatedData['attraction_original_price'];
            $products_plans->price = $validatedData['attraction_price'] ?? null;
            $products_plans->location = $validatedData['location'] ?? null;
            $products_plans->usage_limit = $validatedData['usage_limit'];
            $products_plans->status = 1; // Default to active
            $products_plans->created_at = now();
            $products_plans->updated_at = now();
            $products_plans->save();

            // Create ListProducts for main product
            // $code_products = $code_products;
            // $list_products = new ListProducts();
            // $list_products->products_id = $product->products_id;
            // $list_products->products_plans_id = 0;
            // $list_products->name_product = $validatedData['attraction_name'];
            // $list_products->code_products = $code_products;
            // $list_products->code_products_plans = 0;
            // $list_products->status = 1;
            // $list_products->save();

            // Create ListProducts for products_plans
            $code_products_plans = $GlobalModel->get_code_products_plans($code_products);
            $list_products_plans = new ListProducts();
            $list_products_plans->products_id = $product->products_id;
            $list_products_plans->products_plans_id = $products_plans->products_plans_id;
            $list_products_plans->name_product = $validatedData['attraction_name'];
            $list_products_plans->code_products = $code_products;
            $list_products_plans->code_products_plans = $code_products_plans;
            $list_products_plans->status = 1;
            $list_products_plans->save();

            // Create HokutoPackage record
            $attraction = new Attraction();
            $attraction->attraction_id = $id_api; // Use the attraction_id from form
            $attraction->attraction_name = $validatedData['attraction_name'];
            $attraction->attraction_detail = $validatedData['attraction_detail'] ?? null;
            $attraction->attraction_price = $validatedData['attraction_price'];
            $attraction->attraction_original_price = $validatedData['attraction_original_price'] ?? null;

            $attraction->location = $validatedData['location'] ?? null;
            $attraction->usage_limit = $validatedData['usage_limit'];
            $attraction->user_id = auth()->id();
            $attraction->status = 1; // Default to active
            $attraction->status_confirm = 0; // Default to pending confirmation
            $attraction->created_at = now();
            $attraction->updated_at = now();
            $attraction->save();
            // Handle cover image for both tables
            if ($request->hasFile('attraction_url_img')) {
                $coverImage = $request->file('attraction_url_img');
                if ($coverImage->isValid()) {
                    $imagePath = $coverImage->store('img/attraction_images', 'public');
                    $imagePath = str_replace('img/attraction_images/', '/storage/img/attraction_images/', $imagePath);

                    // Save to HokutoPackageImg table
                    $attraction_img = new AttractionImg();
                    $attraction_img->attraction_id = $attraction->attraction_id;
                    $attraction_img->url_img = $imagePath;
                    $attraction_img->created_at = now();
                    $attraction_img->updated_at = now();
                    $attraction_img->save();

                    // Save to ProductCoverImg table
                    $product_cover_img = new ProductCoverImg();
                    $product_cover_img->products_id = $product->products_id;
                    $product_cover_img->url_img = $imagePath;
                    $product_cover_img->created_at = now();
                    $product_cover_img->updated_at = now();
                    $product_cover_img->save();
                }
            }
            // Handle package items
            if ($request->has('items')) {
                foreach ($request->items as $itemData) {
                    $itemImagePath = null;

                    // Handle item image
                    if (isset($itemData['image']) && $itemData['image']->isValid()) {
                        $itemImage = $itemData['image'];
                        $itemImagePath = $itemImage->store('img/attraction_items', 'public');
                        $itemImagePath = str_replace('img/attraction_items/', '/storage/img/attraction_items/', $itemImagePath);
                    }
                    // Save to HokutoPackageList table
                    $attraction_list = new AttractionList();
                    $attraction_list->attraction_id = $attraction->attraction_id;
                    $attraction_list->products_plans_id = $products_plans->products_plans_id;
                    $attraction_list->attraction_list_name = $itemData['name'];
                    $attraction_list->attraction_list_detail = $itemData['description'] ?? null;
                    $attraction_list->attraction_list_price = $itemData['price'];
                    $attraction_list->attraction_list_price_jpy = $itemData['price_jpy'];
                    $attraction_list->attraction_list_quantity = $itemData['quantity'];
                    $attraction_list->attraction_list_url = $itemData['url'] ?? null;
                    $attraction_list->user_attraction_id = $itemData['user_attraction_id'];
                    $attraction_list->attraction_list_img = $itemImagePath;
                    $attraction_list->created_at = now();
                    $attraction_list->updated_at = now();
                    $attraction_list->save();

                }
            }
            // Commit transaction
            DB::commit();
            // Log the successful creation
            Log::info('Attraction created successfully', [
                'attraction_id' => $attraction->attraction_id,
                'attraction_name' => $attraction->attraction_name,
                'user_id' => auth()->id(),
                'items_count' => count($request->items)
            ]);
            return response()->json([
                'success' => true,
                'message' => 'เพิ่มแพ็คเกจ Attraction สำเร็จ',
                'attraction_id' => $attraction->attraction_id
            ]);
        } catch (\Exception $e) {
            // Rollback transaction on error
            DB::rollback();
            throw $e;
        }
    } catch (\Illuminate\Validation\ValidationException $e) {
        Log::error('Validation error creating hokuto package: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'ข้อมูลไม่ถูกต้อง',
            'errors' => $e->errors()
        ], 422);
            } catch (\Exception $e) {
            Log::error('Error creating hokuto package: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการเพิ่มแพ็คเกจ Attraction: ' . $e->getMessage()
            ], 500);
        }
    }
    public function attraction_list($id)
    {
        // Paginate the attractions
        $attraction_list = AttractionList::where('attraction_id', $id)->paginate(10);  // Example: 10 items per page

        return view('attraction.list', compact('attraction_list'));
    }

    public function attraction_delete($id)
    {
        try {
            // Check if user has permission to delete
            $user = auth()->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'กรุณาเข้าสู่ระบบก่อนดำเนินการ'
                ], 401);
            }

            // Start database transaction
            DB::beginTransaction();

            try {
                $attraction = Attraction::findOrFail($id);

                // Check if user can delete this attraction (creator or admin)
                // if ($attraction->user_id != $user->id && $user->type != 1) {
                //     return response()->json([
                //         'success' => false,
                //         'message' => 'คุณไม่มีสิทธิ์ลบแพ็คเกจนี้'
                //     ], 403);
                // }

                // Delete related records and files
                $attractionList = AttractionList::where('attraction_id', $id)->get();
                foreach ($attractionList as $item) {
                    // Delete item image file
                    if ($item->attraction_list_img) {
                        $imagePath = str_replace('/storage/img/attraction_items/', 'img/attraction_items/', $item->attraction_list_img);
                        if (Storage::disk('public')->exists($imagePath)) {
                            Storage::disk('public')->delete($imagePath);
                        }
                    }
                }
                AttractionList::where('attraction_id', $id)->delete();

                // Delete cover image file
                $attractionImg = AttractionImg::where('attraction_id', $id)->first();
                if ($attractionImg && $attractionImg->url_img) {
                    $imagePath = str_replace('/storage/img/attraction_images/', 'img/attraction_images/', $attractionImg->url_img);
                    if (Storage::disk('public')->exists($imagePath)) {
                        Storage::disk('public')->delete($imagePath);
                    }
                }
                AttractionImg::where('attraction_id', $id)->delete();

                // Delete from Products table if exists
                $product = Products::where('source', 'attraction')->where('product_name', $attraction->attraction_name)->first();
                if ($product) {
                    // Delete product cover image file
                    $productCoverImg = ProductCoverImg::where('products_id', $product->products_id)->first();
                    if ($productCoverImg && $productCoverImg->url_img) {
                        $imagePath = str_replace('/storage/img/attraction_images/', 'img/attraction_images/', $productCoverImg->url_img);
                        if (Storage::disk('public')->exists($imagePath)) {
                            Storage::disk('public')->delete($imagePath);
                        }
                    }

                    Products_Plans::where('products_id', $product->products_id)->delete();
                    ListProducts::where('products_id', $product->products_id)->delete();
                    ProductCoverImg::where('products_id', $product->products_id)->delete();
                    $product->delete();
                }

                // Delete the attraction
                $attraction->delete();

                // Commit transaction
                DB::commit();

                // Log the successful deletion
                Log::info('Attraction deleted successfully', [
                    'attraction_id' => $id,
                    'user_id' => auth()->id()
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'ลบสถานที่ท่องเที่ยวสำเร็จ'
                ]);

            } catch (\Exception $e) {
                // Rollback transaction on error
                DB::rollback();
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('Error deleting attraction: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการลบสถานที่ท่องเที่ยว: ' . $e->getMessage()
            ], 500);
        }
    }

    public function attraction_edit($id)
    {
        try {
            $attraction = Attraction::findOrFail($id);

            // Get cover image
            $coverImage = AttractionImg::where('attraction_id', $id)->first();

            // Get items
            $items = AttractionList::where('attraction_id', $id)->get();

            // Get product for type_form_linktivity
            $product = Products::where('source', 'attraction')->where('product_name', $attraction->attraction_name)->first();

            // If no product found by name, try to find by other criteria
            if (!$product) {
                // Try to find by product_params or other fields
                $product = Products::where('source', 'attraction')
                    ->where(function($query) use ($attraction) {
                        $query->where('product_name', 'LIKE', '%' . $attraction->attraction_name . '%')
                              ->orWhere('desciption_name', 'LIKE', '%' . $attraction->attraction_name . '%');
                    })
                    ->first();
            }

            // If still no product found, create a default object
            if (!$product) {
                $product = (object) [
                    'type_form_linktivity' => null
                ];

                // Optionally create a product record for this attraction
                try {
                    $newProduct = new Products();
                    $newProduct->source = 'attraction';
                    $newProduct->product_name = $attraction->attraction_name;
                    $newProduct->desciption_name = $attraction->attraction_detail;
                    $newProduct->type_form_linktivity = null; // Will be set when user selects
                    $newProduct->created_at = now();
                    $newProduct->updated_at = now();
                    $newProduct->save();

                    $product = $newProduct;
                } catch (\Exception $e) {
                    Log::error('Failed to create product record: ' . $e->getMessage());
                }
            }

            $attraction_list = AttractionList::all();
            $usershotel = UsersHotel::where('type', 2)->get();
            $type_form = FormProduct::all();

            // Get the latest product for id_api (send as array like airalo)
            $product_for_id_api = Products::where('source', 'attraction')->orderBy('created_at', 'desc')->get();

            return view('attraction.edit', compact('attraction', 'coverImage', 'items', 'attraction_list', 'usershotel', 'product', 'product_for_id_api', 'type_form'));
        } catch (\Exception $e) {
            Log::error('Error loading attraction for edit: ' . $e->getMessage());
            return redirect()->route('attraction_dashboard')->with('error', 'ไม่พบแพ็คเกจที่ต้องการแก้ไข');
        }
    }

    public function post_attraction_edit(Request $request, $id)
    {
        try {
            // Validate the request data
            $validatedData = $request->validate([
                'attraction_name' => 'required|string|unique:attraction,attraction_name,' . $id . ',attraction_id|max:255',
                'type_form' => 'required|integer',
                'attraction_detail' => 'nullable|string',
                'attraction_price' => 'required|numeric|min:0',
                'attraction_original_price' => 'nullable|numeric|min:0',
                'location' => 'nullable|string|max:255',
                'usage_limit' => 'required|integer|min:1',
                'attraction_url_img' => 'nullable|file|mimes:webp|max:2048',
                'id_api' => 'nullable|string',
                'items' => 'required|array|min:1',
                'items.*.name' => 'required|string|max:255',
                'items.*.description' => 'nullable|string',
                'items.*.price' => 'required|numeric|min:0',
                'items.*.price_jpy' => 'required|numeric|min:0',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.user_attraction_id' => 'required|integer|exists:users_hotel,id',
                'items.*.image' => 'nullable|file|mimes:webp|max:2048',
            ], [
                'attraction_name.required' => 'กรุณากรอกชื่อแพ็คเกจ',
                'attraction_name.unique' => 'ชื่อแพ็คเกจนี้มีอยู่ในระบบแล้ว กรุณาใช้ชื่ออื่น',
                'attraction_name.max' => 'ชื่อแพ็คเกจต้องไม่เกิน 255 ตัวอักษร',
                'attraction_price.required' => 'กรุณากรอกราคาแพ็คเกจ',
                'attraction_price.numeric' => 'ราคาแพ็คเกจต้องเป็นตัวเลข',
                'attraction_price.min' => 'ราคาแพ็คเกจต้องไม่น้อยกว่า 0',
                'attraction_original_price.numeric' => 'ราคาเดิมต้องเป็นตัวเลข',
                'attraction_original_price.min' => 'ราคาเดิมต้องไม่น้อยกว่า 0',
                'location.max' => 'สถานที่ต้องไม่เกิน 255 ตัวอักษร',
                'usage_limit.integer' => 'จำนวนการใช้งานต้องเป็นตัวเลขเต็ม',
                'usage_limit.min' => 'จำนวนการใช้งานต้องไม่น้อยกว่า 1',
                'attraction_url_img.file' => 'ไฟล์รูปภาพไม่ถูกต้อง',
                'attraction_url_img.mimes' => 'รองรับเฉพาะไฟล์ webp',
                'attraction_url_img.max' => 'ขนาดไฟล์รูปภาพต้องไม่เกิน 2MB',
                'items.required' => 'กรุณาเพิ่มรายการสินค้าอย่างน้อย 1 รายการ',
                'items.min' => 'กรุณาเพิ่มรายการสินค้าอย่างน้อย 1 รายการ',
                'items.*.name.required' => 'กรุณากรอกชื่อสินค้า',
                'items.*.price.required' => 'กรุณากรอกราคาสินค้า',
                'items.*.price.numeric' => 'ราคาสินค้าต้องเป็นตัวเลข',
                'items.*.price.min' => 'ราคาสินค้าต้องไม่น้อยกว่า 0',
                'items.*.price_jpy.required' => 'กรุณากรอกราคาสินค้าJPY',
                'items.*.price_jpy.numeric' => 'ราคาสินค้าJPY ต้องเป็นตัวเลข',
                'items.*.price_jpy.min' => 'ราคาสินค้าJPY ต้องไม่น้อยกว่า 0',
                'items.*.quantity.required' => 'กรุณากรอกจำนวนสินค้า',
                'items.*.quantity.integer' => 'จำนวนสินค้าต้องเป็นตัวเลขเต็ม',
                'items.*.quantity.min' => 'จำนวนสินค้าต้องไม่น้อยกว่า 1',
                'items.*.user_attraction_id.required' => 'กรุณาเลือก User สำหรับสินค้า',
                'items.*.user_attraction_id.integer' => 'User ID ต้องเป็นตัวเลข',
                'items.*.user_attraction_id.exists' => 'User ที่เลือกไม่มีอยู่ในระบบ',
                'items.*.image.file' => 'ไฟล์รูปภาพสินค้าไม่ถูกต้อง',
                'items.*.image.mimes' => 'รองรับเฉพาะไฟล์ webp สำหรับรูปภาพสินค้า',
                'items.*.image.max' => 'ขนาดไฟล์รูปภาพสินค้าต้องไม่เกิน 2MB',
            ]);

            // Start database transaction
            DB::beginTransaction();

            try {
                $GlobalModel = new GlobalModel();

                // Find existing attraction
                $attraction = Attraction::findOrFail($id);
                $product = Products::where('source', 'attraction')->where('product_name', $attraction->attraction_name)->first();
                $products_plans = null;
                if ($product) {
                    $products_plans = Products_Plans::where('products_id', $product->products_id)->first();
                }

                // Generate slug for product if name changed
                if ($attraction->attraction_name !== $validatedData['attraction_name']) {
                    $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
                        'product_name' => $validatedData['attraction_name']
                    ]);

                    $slug = null;
                    if ($response->successful()) {
                        $responseData = $response->json();
                        if (isset($responseData['product_params'])) {
                            $slug = $responseData['product_params'];
                        }
                    }

                    // Update Products record
                    if ($product) {
                        $product->product_params = $slug;
                        $product->product_name = $validatedData['attraction_name'];
                        $product->desciption_name = $validatedData['attraction_detail'] ?? null;
                        $product->type_form_linktivity = $validatedData['type_form'];
                        $product->user_id_update= auth()->id();

                        $product->updated_at = now();
                        $product->save();
                    }
                } else {
                    // Update type_form even if name hasn't changed
                    if ($product) {
                        $product->type_form_linktivity = $validatedData['type_form'];
                        $product->updated_at = now();
                        $product->save();
                    }
                }

                // Update Products_Plans record
                if ($products_plans) {
                    $products_plans->name = $validatedData['attraction_name'];
                    $products_plans->day = $validatedData['attraction_name'];
                    $products_plans->initial_price = $validatedData['attraction_original_price'];
                    $products_plans->price = $validatedData['attraction_price'] ?? null;
                    $products_plans->location = $validatedData['location'] ?? null;
                    $products_plans->usage_limit = $validatedData['usage_limit'];
                    $products_plans->updated_at = now();
                    $products_plans->save();
                }

                // Update Attraction record
                $attraction->attraction_name = $validatedData['attraction_name'];
                $attraction->attraction_detail = $validatedData['attraction_detail'] ?? null;
                $attraction->attraction_price = $validatedData['attraction_price'];
                $attraction->attraction_original_price = $validatedData['attraction_original_price'] ?? null;
                $attraction->location = $validatedData['location'] ?? null;
                $attraction->usage_limit = $validatedData['usage_limit'];
                $attraction->user_id_updated= auth()->id();

                $attraction->updated_at = now();
                $attraction->save();

                // Handle cover image update
                if ($request->hasFile('attraction_url_img')) {
                    $coverImage = $request->file('attraction_url_img');
                    if ($coverImage->isValid()) {
                        $imagePath = $coverImage->store('img/attraction_images', 'public');
                        $imagePath = str_replace('img/attraction_images/', '/storage/img/attraction_images/', $imagePath);

                        // Update AttractionImg table
                        $attraction_img = AttractionImg::where('attraction_id', $attraction->attraction_id)->first();
                        if ($attraction_img) {
                            $attraction_img->url_img = $imagePath;
                            $attraction_img->updated_at = now();
                            $attraction_img->save();
                        }

                        // Update ProductCoverImg table
                        if ($product) {
                            $product_cover_img = ProductCoverImg::where('products_id', $product->products_id)->first();
                            if ($product_cover_img) {
                                $product_cover_img->url_img = $imagePath;
                                $product_cover_img->updated_at = now();
                                $product_cover_img->save();
                            }
                        }
                    }
                } elseif ($request->has('existing_cover_image')) {
                    // Keep existing cover image
                    $imagePath = $request->existing_cover_image;
                    
                    // Ensure the path is properly formatted
                    if (!str_starts_with($imagePath, '/storage/')) {
                        $imagePath = '/storage/' . $imagePath;
                    }

                    // Update AttractionImg table
                    $attraction_img = AttractionImg::where('attraction_id', $attraction->attraction_id)->first();
                    if ($attraction_img) {
                        $attraction_img->url_img = $imagePath;
                        $attraction_img->updated_at = now();
                        $attraction_img->save();
                    }

                    // Update ProductCoverImg table
                    if ($product) {
                        $product_cover_img = ProductCoverImg::where('products_id', $product->products_id)->first();
                        if ($product_cover_img) {
                            $product_cover_img->url_img = $imagePath;
                            $product_cover_img->updated_at = now();
                            $product_cover_img->save();
                        }
                    }
                } else {
                    // If no new image uploaded and no existing image data sent, keep the current image
                    $attraction_img = AttractionImg::where('attraction_id', $attraction->attraction_id)->first();
                    if ($attraction_img && $attraction_img->url_img) {
                        // Update ProductCoverImg table with current image
                        if ($product) {
                            $product_cover_img = ProductCoverImg::where('products_id', $product->products_id)->first();
                            if ($product_cover_img) {
                                $product_cover_img->url_img = $attraction_img->url_img;
                                $product_cover_img->updated_at = now();
                                $product_cover_img->save();
                            }
                        }
                    }
                }


                // Handle package items update
                if ($request->has('items')) {
                    // Get existing items to preserve images
                    $existingItems = AttractionList::where('attraction_id', $attraction->attraction_id)->get();

                    // Delete existing items
                    AttractionList::where('attraction_id', $attraction->attraction_id)->delete();

                    foreach ($request->items as $itemIndex => $itemData) {
                        $itemImagePath = null;

                        // Try to find existing item by index to preserve image
                        $existingItem = $existingItems->get($itemIndex);

                        // Handle item image update
                        if (isset($itemData['image']) && $itemData['image']->isValid()) {
                            $itemImage = $itemData['image'];
                            $itemImagePath = $itemImage->store('img/attraction_items', 'public');
                            $itemImagePath = str_replace('img/attraction_items/', '/storage/img/attraction_items/', $itemImagePath);
                        } elseif (isset($itemData['existing_image'])) {
                            // Use existing image path from form
                            $itemImagePath = $itemData['existing_image'];
                            
                            // Ensure the path is properly formatted
                            if (!str_starts_with($itemImagePath, '/storage/')) {
                                $itemImagePath = '/storage/' . $itemImagePath;
                            }
                        } elseif ($existingItem && $existingItem->attraction_list_img) {
                            // Keep existing image if no new image uploaded
                            $itemImagePath = $existingItem->attraction_list_img;
                        }

                        // Create new AttractionList record
                        $attraction_list = new AttractionList();
                        $attraction_list->attraction_id = $attraction->attraction_id;
                        $attraction_list->products_plans_id = $products_plans ? $products_plans->products_plans_id : null;
                        $attraction_list->attraction_list_name = $itemData['name'];
                        $attraction_list->attraction_list_detail = $itemData['description'] ?? null;
                        $attraction_list->attraction_list_price = $itemData['price'];
                        $attraction_list->attraction_list_price_jpy = $itemData['price_jpy'];
                        $attraction_list->attraction_list_quantity = $itemData['quantity'];
                        $attraction_list->attraction_list_url = $itemData['url'] ?? null;
                        $attraction_list->user_attraction_id = $itemData['user_attraction_id'];
                        $attraction_list->attraction_list_img = $itemImagePath;
                        $attraction_list->created_at = now();
                        $attraction_list->updated_at = now();
                        $attraction_list->save();
                    }
                }

                // Commit transaction
                DB::commit();

                // Log the successful update
                Log::info('Attraction updated successfully', [
                    'attraction_id' => $attraction->attraction_id,
                    'attraction_name' => $attraction->attraction_name,
                    'items_count' => count($request->items)
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'อัปเดตสำเร็จ',
                    'attraction_id' => $attraction->attraction_id
                ]);

            } catch (\Exception $e) {
                // Rollback transaction on error
                DB::rollback();
                throw $e;
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error updating attraction: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'ข้อมูลไม่ถูกต้อง',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error updating attraction: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'เกิดข้อผิดพลาดในการอัปเดต: ' . $e->getMessage()
            ], 500);
        }
    }
}
