<?php

namespace App\Http\Controllers;


use App\Models\Hotel;
use App\Models\HotelCategory;
use App\Models\HotelType;
use App\Models\HotelPlans;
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

        $query = Hotel::query()->where('status_addproduct', 0);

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


}
