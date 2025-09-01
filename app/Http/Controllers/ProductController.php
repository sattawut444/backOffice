<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;

use App\Models\ArlCoverages;
use App\Models\CurrencyUob;
use App\Models\FormProduct;
use App\Models\GlobalModel;
use App\Models\GroupProduct;
use App\Models\Linktivity;
use App\Models\LinktivityPlans;
use App\Models\LinktivityPriceInformationItems;
use App\Models\ListProducts;
use App\Models\MainCategories;
use App\Models\MainSubCategories1;
use App\Models\MainSubCategories2;
use App\Models\MainSubCategories3;
use App\Models\MainSubCategories4;
use App\Models\MainSubCategories5;
use App\Models\NTA;
use App\Models\NTAPlans;
use App\Models\Partner;
use App\Models\ProductCoverImg;
use App\Models\Products;
use App\Models\Products_Plans;
use App\Models\ProductsAboutus;
use App\Models\ProductsContact;
use App\Models\ProductsDesciptionimg;
use App\Models\ProductsGroupPrice;
use App\Models\ProductsGroupPriceList;
use App\Models\ProductsGroupCombo;
use App\Models\ProductsGroupComboList;
use App\Models\ProductsGroupComboPicture;
use App\Models\ProductsHighlightimg;
use App\Models\ProductsMainCategories;
use App\Models\ProductsMainSubCategories1;
use App\Models\ProductsMainSubCategories2;
use App\Models\ProductsMainSubCategories3;
use App\Models\ProductsMainSubCategories4;
use App\Models\ProductsMainSubCategories5;
use App\Models\ProductsSpecialOffer;
use App\Models\ProductsVoucherNote;
use App\Models\ProductsTage;
use App\Models\ProductType;
use App\Models\Tags;
use App\Models\JTR;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\ProductPlansImg;

// Airalo
use App\Models\AiraloOperators;
use App\Models\AiraloType;
// Vacay
use App\Models\VacayPackages;
use App\Models\VacayRegion;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function addproduct($id, Request $request)
    {
        $partner_id = $request->partner_id;
        $partner = Partner::find($partner_id);
        $product_type = ProductType::where('partner_id', $partner_id)->get();
        $linktivity = Linktivity::where('id_api', $id)->get();
        $linktivity_plans = LinktivityPlans::join('linktivity_price_information_items', 'linktivity_plans.linktivity_plans_id', '=', 'linktivity_price_information_items.linktivity_plans_id')
            ->where('linktivity_plans.linktivity_id', $linktivity[0]->linktivity_id)
            ->get();

        $GlobalModel = new GlobalModel();

        // ดึงข้อมูล tags ที่เชื่อมโยงกับ products
        $products_tage = DB::table('products_tage')
            ->join('tags', 'tags.tags_id', '=', 'products_tage.tags_id')
            ->where('products_tage.products_id', $id)
            ->pluck('tags.name'); // ดึงชื่อ tag แทน

        $currency_uob = CurrencyUob::find(1);
        $groupproduct = GroupProduct::all();
        $type_form = FormProduct::whereIn('form_product_id', [3, 4, 5, 6, 7])->get();

        $main_categories = MainCategories::all();
        $main_sub_categories1 = MainSubCategories1::all();
        $main_sub_categories2 = MainSubCategories2::all();
        $main_sub_categories3 = MainSubCategories3::all();
        $main_sub_categories4 = MainSubCategories4::all();
        $main_sub_categories5 = MainSubCategories5::all();

        // dd($type_form);
        return view('product.addproduct', compact('id', 'partner', 'product_type', 'linktivity', 'linktivity_plans', 'currency_uob', 'groupproduct', 'type_form', 'main_categories', 'main_sub_categories1', 'main_sub_categories2', 'main_sub_categories3', 'main_sub_categories4', 'main_sub_categories5', 'products_tage'));
    }

    public function dashboardlinktivity(Request $request)
    {
        $search = $request->search;

        $linktivity =  Linktivity::where('status', 'ACTIVE')->where('status_addproduct', 0);
        if ($search != null) {
            $linktivity = $linktivity->where('title', 'like', '%' . $search . '%');
        }

        $countlinktivity = $linktivity->count();

        $linktivity = $linktivity->paginate(20);


        // dd($linktivity);
        return view('product.linktivity.dashboard', compact('linktivity', 'countlinktivity', 'search'));
    }

    public function post_addproductlinktivity(Request $request)
    {
        $userId = auth()->id();
        $validatedData = $request->validate([
            'tags' => 'nullable|string', // Tags จะถูกส่งเป็น JSON string
            'id_api' => 'required|unique:products,id_api',
            'product_name' => 'required|unique:products,product_name',  // เพิ่มการตรวจสอบไม่ให้ชื่อซ้ำ
        ], [
            'id_api.unique' => 'คุณได้เพิ่มสินค้านี้เข้าไปในระบบเเล้ว',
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
            $highlight_name = $request->highlight_text;
            $about_us_name = $request->about_us_text;
            $special_offer_name = $request->special_offer_text;
            $voucher_note_name = $request->voucher_note_text;
            $contact_name = $request->contact_text;
            $product_return_name = $request->product_return_name;
            $product_return_policy_name = $request->product_return_policy_name;
            $coverimg = $request->file('coverimg');
            $desciptionimg = $request->file('desciptionimg');
            $highlightimg = $request->file('highlightimg');
            $about_us = $request->file('about_us');
            $special_offer = $request->file('special_offer');
            $voucher_note = $request->file('voucher_note');
            $contact = $request->file('contact');
            $plans = json_decode($request->input('plans'), true);

            $group_product = $request->input('group_product', []);
            $product_main_sub_categories1 = $request->input('product_main_sub_categories1', []);
            $product_main_sub_categories2 = $request->input('product_main_sub_categories2', []);
            $product_main_sub_categories3 = $request->input('product_main_sub_categories3', []);
            $product_main_sub_categories4 = $request->input('product_main_sub_categories4', []);
            $product_main_sub_categories5 = $request->input('product_main_sub_categories5', []);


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
            $product->highlight_name = $highlight_name;
            $product->about_us_name = $about_us_name;
            $product->special_offer_name = $special_offer_name;
            $product->voucher_note_name = $voucher_note_name;
            $product->contact_name = $contact_name;
            $product->product_return_name = $product_return_name;
            $product->product_return_policy_name = $product_return_policy_name;

            $product->desciption_name_title =  $request->input('desciption_name_title');
            $product->highlight_name_title =  $request->input('highlight_name_title');
            $product->about_us_name_title =  $request->input('about_us_name_title');
            $product->special_offer_name_title =  $request->input('special_offer_name_title');
            $product->voucher_note_name_title =  $request->input('voucher_note_name_title');
            $product->contact_name_title =  $request->input('contact_name_title');
            $product->product_return_name_title =  $request->input('product_return_name_title');
            $product->product_return_policy_name_title =  $request->input('product_return_policy_name_title');

            $product->status = 1;
            $product->user_id_created = $userId;
            $product->source = "linktivity";

            if ($promotion_start_date != null && $promotion_start_time != null && $promotion_end_date != null && $promotion_end_time != null) {
                $product->promotion_state = 1;
            }

            $product_type = ProductType::find($product_type_id);
            $code = "JP" . $product_type->short_type;
            $code_products = $GlobalModel->get_code_products($code);
            $product->code_products = $code_products;

            $product->save();

            $products_id = $product->products_id;

            if ($request->tags) {
                // แปลง tags เป็น array
                $tags = json_decode($request->tags, true);

                foreach ($tags as $tag) {
                    // ตรวจสอบว่ามี tag อยู่ในตาราง tags หรือไม่ ถ้าไม่มีให้สร้างใหม่
                    $existingTag = Tags::firstOrCreate(['name' => $tag]);

                    // เพิ่ม tag เข้าไปใน products_tage
                    $products_tage = new ProductsTage();
                    $products_tage->products_id = $products_id;  // ใช้ $products_id ที่ถูกต้อง
                    $products_tage->tags_id = $existingTag->tags_id;  // ใส่ tags_id ที่ได้จากการสร้างหรือหา tag
                    $products_tage->save();
                }
            }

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
                    // Example assuming you have a Plan model
                    $newPlan = new Products_Plans();
                    $newPlan->products_id = $product->products_id;
                    $newPlan->linktivity_plans_id = $plan['linktivity_plans_id'];
                    $newPlan->day = $plan['plans'];
                    $newPlan->name = $plan['planTypes'];
                    $newPlan->original_amount = $plan['originalAmount'];
                    $newPlan->initial_price = $plan['initialPrice'];
                    $newPlan->price = $plan['prices'];
                    $newPlan->flash_sale_price = $plan['flash_sale_price'];
                    $newPlan->save();

                    $code_products_plans = $GlobalModel->get_code_products_plans($code_products);
                    $list_products_plans = new ListProducts();
                    $list_products_plans->products_id = $product->products_id;
                    $list_products_plans->products_plans_id = $newPlan->products_plans_id;
                    $list_products_plans->name_product = $plan['plans'] . " {" . $plan['planTypes'] . "}";
                    $list_products_plans->code_products = $code_products;
                    $list_products_plans->code_products_plans = $code_products_plans;
                    $list_products_plans->status = 1;
                    $list_products_plans->save();
                }
            }

            if ($group_product) {
                foreach ($group_product as $key => $name) {
                    $main_categories = MainCategories::find($name);

                    if ($main_categories) {
                        $products_main_categories = new ProductsMainCategories();
                        $products_main_categories->products_id = $product->products_id;
                        $products_main_categories->main_categories_id = $name;
                        $products_main_categories->discount = $main_categories->discount;
                        $products_main_categories->save();
                    }
                }
            }

            if ($product_main_sub_categories1) {
                $products_main_sub_categories1 = ProductsMainSubCategories1::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories1 as $key => $name) {
                    $products_main_sub_categories1 = new ProductsMainSubCategories1();
                    $products_main_sub_categories1->products_id = $product->products_id;
                    $products_main_sub_categories1->main_sub_categories1_id = $name;
                    $products_main_sub_categories1->save();
                }
            }

            if ($product_main_sub_categories2) {
                $products_main_sub_categories2 = ProductsMainSubCategories2::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories2 as $key => $name) {
                    $products_main_sub_categories2 = new ProductsMainSubCategories2();
                    $products_main_sub_categories2->products_id = $product->products_id;
                    $products_main_sub_categories2->main_sub_categories2_id = $name;
                    $products_main_sub_categories2->save();
                }
            }

            if ($product_main_sub_categories3) {
                $products_main_sub_categories3 = ProductsMainSubCategories3::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories3 as $key => $name) {
                    $products_main_sub_categories3 = new ProductsMainSubCategories3();
                    $products_main_sub_categories3->products_id = $product->products_id;
                    $products_main_sub_categories3->main_sub_categories3_id = $name;
                    $products_main_sub_categories3->save();
                }
            }

            if ($product_main_sub_categories4) {
                $products_main_sub_categories4 = ProductsMainSubCategories4::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories4 as $key => $name) {
                    $products_main_sub_categories4 = new ProductsMainSubCategories4();
                    $products_main_sub_categories4->products_id = $product->products_id;
                    $products_main_sub_categories4->main_sub_categories4_id = $name;
                    $products_main_sub_categories4->save();
                }
            }

            if ($product_main_sub_categories5) {
                $products_main_sub_categories5 = ProductsMainSubCategories5::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories5 as $key => $name) {
                    $products_main_sub_categories5 = new ProductsMainSubCategories5();
                    $products_main_sub_categories5->products_id = $product->products_id;
                    $products_main_sub_categories5->main_sub_categories5_id = $name;
                    $products_main_sub_categories5->save();
                }
            }

            if ($request->hasFile('coverimg')) {
                foreach ($coverimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/coverimg', 'public');
                        $imagePath = str_replace('img/coverimg/', '/storage/img/coverimg/', $imagePath);
                        $products_desciptionimg = new ProductCoverImg();
                        $products_desciptionimg->products_id = $product->products_id;
                        $products_desciptionimg->url_img = $imagePath;
                        $products_desciptionimg->save();
                    }
                }
            }

            if ($request->hasFile('desciptionimg')) {
                foreach ($desciptionimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/desciptionimg', 'public');
                        $imagePath = str_replace('img/desciptionimg/', '/storage/img/desciptionimg/', $imagePath);
                        $products_desciptionimg = new ProductsDesciptionimg();
                        $products_desciptionimg->products_id = $product->products_id;
                        $products_desciptionimg->url_img = $imagePath;
                        $products_desciptionimg->save();
                    }
                }
            }

            if ($request->hasFile('highlightimg')) {
                foreach ($highlightimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/highlightimg', 'public');
                        $imagePath = str_replace('img/highlightimg/', '/storage/img/highlightimg/', $imagePath);
                        $products_highlightimg = new ProductsHighlightimg();
                        $products_highlightimg->products_id = $product->products_id;
                        $products_highlightimg->url_img = $imagePath;
                        $products_highlightimg->save();
                    }
                }
            }

            if ($request->hasFile('about_us')) {
                foreach ($about_us as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/aboutusimg', 'public');
                        $imagePath = str_replace('img/aboutusimg/', '/storage/img/aboutusimg/', $imagePath);
                        $products_about_us = new ProductsAboutus();
                        $products_about_us->products_id = $product->products_id;
                        $products_about_us->url_img = $imagePath;
                        $products_about_us->save();
                    }
                }
            }

            if ($request->hasFile('special_offer')) {
                foreach ($special_offer as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/Specialofferimg', 'public');
                        $imagePath = str_replace('img/Specialofferimg/', '/storage/img/Specialofferimg/', $imagePath);
                        $products_special_offer = new ProductsSpecialOffer();
                        $products_special_offer->products_id = $product->products_id;
                        $products_special_offer->url_img = $imagePath;
                        $products_special_offer->save();
                    }
                }
            }

            if ($request->hasFile('voucher_note')) {
                foreach ($voucher_note as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/Vouchernoteimg', 'public');
                        $imagePath = str_replace('img/Vouchernoteimg/', '/storage/img/Vouchernoteimg/', $imagePath);
                        $products_voucher_note = new ProductsVoucherNote();
                        $products_voucher_note->products_id = $product->products_id;
                        $products_voucher_note->url_img = $imagePath;
                        $products_voucher_note->save();
                    }
                }
            }

            if ($request->hasFile('contact')) {
                foreach ($contact as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/contactimg', 'public');
                        $imagePath = str_replace('img/contactimg/', '/storage/img/contactimg/', $imagePath);
                        $products_contact = new ProductsContact();
                        $products_contact->products_id = $product->products_id;
                        $products_contact->url_img = $imagePath;
                        $products_contact->save();
                    }
                }
            }

            $linktivity = Linktivity::where('id_api', $id_api)->get();
            $update = Linktivity::find($linktivity[0]->linktivity_id);
            $update->status_addproduct = 1;
            $update->save();

            return response()->json(['message' => 'Form submitted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }
    public function dashboardproducts(Request $request)
    {
        $search = $request->search;
        $source = $request->source;

        // เช็คสินค้า ของเรากับของ api --------------------
        $airalo = Products::where('source', 'airalo')->get();
        $vacay = Products::where('source', 'vacay')->get();
        // if ($airalo->isNotEmpty()) {
        //     foreach ($airalo as $item) {
        //         $productApi = AiraloOperators::where('id', $item->id_api)->first();
        //         $product = Products::where('products_id', $item->products_id)->first();
        //         if ($product) {
        //             $product->status = is_null($productApi) ? 0 : 1;
        //             $product->save();
        //         }
        //     }
        // }
        // if ($vacay->isNotEmpty()) {
        //     foreach ($vacay as $item) {
        //         $productApi = VacayPackages::where('id', $item->id_api)->first();
        //         $product = Products::where('products_id', $item->products_id)->first();
        //         if ($product) {
        //             $product->status = is_null($productApi) ? 0 : 1;
        //             $product->save();
        //         }
        //     }
        // }

        $product = Products::query();

        if ($search != null) {
            $product = $product->where(function ($query) use ($search) {
                $query->where('product_name', 'like', '%' . $search . '%')
                    ->orWhere('code_products', $search);
            });
        }

        if ($source == "linktivity") {
            $product = $product->where('source', 'like', '%' . $source . '%');
        }
        if ($source == "nta") {
            $product = $product->where('source', 'like', '%' . $source . '%');
        }
        if ($source == "jtr") {
            $product = $product->where('source', 'like', '%' . $source . '%');
        }
        if ($source == "airalo") {
            $product = $product->where('source', 'like', '%' . $source . '%');
        }
        if ($source == "vacay") {
            $product = $product->where('source', 'like', '%' . $source . '%');
        }
        if ($source == "customize") {
            $product = $product->where('source', 'like', '%' . $source . '%');
        }
        if ($source == "hotel_hokuto") {
            $product = $product->where('source', 'like', '%' . $source . '%');
        }
        if ($source == "attraction") {
            $product = $product->where('source', 'like', '%' . $source . '%');
        }

        $countproduct = $product->count();

        // ยกเว้น products_id ที่ source เป็น "comboJTR"
        $product = $product->whereNot(function ($query) {
            $query->where('source', 'comboJTR');
        });

        $product = $product->paginate(20);

        $user = Auth::user();

        return view('product.dashboard', compact('product', 'countproduct', 'search', 'source', 'user'));
    }

    public function editproduct($id, Request $request)
    {

        $products = Products::find($id);

        $product_type_id = ProductType::find($products->product_type_id);
        $product_type = ProductType::where('partner_id', $product_type_id->partner_id)->get();

        // ดึงข้อมูล tags ที่เชื่อมโยงกับ products
        $products_tage = DB::table('products_tage')
            ->join('tags', 'tags.tags_id', '=', 'products_tage.tags_id')
            ->where('products_tage.products_id', $id)
            ->pluck('tags.name'); // ดึงชื่อ tag แทน

        $currency_uob = CurrencyUob::find(2);
        $products_plans = Products_Plans::where('products_id', $id)->orderBy('products_plans_id')->get();
        $product_cover_img = ProductCoverImg::where('products_id', $id)->get();
        $products_desciptionimg = ProductsDesciptionimg::where('products_id', $id)->get();
        $products_highlightimg = ProductsHighlightimg::where('products_id', $id)->get();
        $products_about_us = ProductsAboutus::where('products_id', $id)->get();
        $products_special_offer = ProductsSpecialOffer::where('products_id', $id)->get();
        $products_voucher_note = ProductsVoucherNote::where('products_id', $id)->get();
        $products_contact = ProductsContact::where('products_id', $id)->get();

        $products_main_categories = ProductsMainCategories::where('products_id', $id)->get();
        $products_main_categories = $products_main_categories->pluck('main_categories_id')->all();

        $products_main_sub_categories1 = ProductsMainSubCategories1::where('products_id', $id)->get();
        $products_main_sub_categories1 = $products_main_sub_categories1->pluck('main_sub_categories1_id')->all();

        $products_main_sub_categories2 = ProductsMainSubCategories2::where('products_id', $id)->get();
        $products_main_sub_categories2 = $products_main_sub_categories2->pluck('main_sub_categories2_id')->all();

        $products_main_sub_categories3 = ProductsMainSubCategories3::where('products_id', $id)->get();
        $products_main_sub_categories3 = $products_main_sub_categories3->pluck('main_sub_categories3_id')->all();

        $products_main_sub_categories4 = ProductsMainSubCategories4::where('products_id', $id)->get();
        $products_main_sub_categories4 = $products_main_sub_categories4->pluck('main_sub_categories4_id')->all();

        $products_main_sub_categories5 = ProductsMainSubCategories5::where('products_id', $id)->get();
        $products_main_sub_categories5 = $products_main_sub_categories5->pluck('main_sub_categories5_id')->all();

        $main_categories = MainCategories::all();
        $main_sub_categories1 = MainSubCategories1::all();
        $main_sub_categories2 = MainSubCategories2::all();
        $main_sub_categories3 = MainSubCategories3::all();
        $main_sub_categories4 = MainSubCategories4::all();
        $main_sub_categories5 = MainSubCategories5::all();

        $GlobalModel = new GlobalModel();
        $type_form = FormProduct::all();

        if($products->source == "hotel_hokuto"){

            $plan_img = ProductPlansImg::where('products_id', $id)->get();
            $products_id = $id; // เพิ่มการกำหนดค่า products_id

            return view('product.hotel.hotel_hakuto_edit', compact('products', 'product_type', 'products_plans', 'currency_uob', 'products_desciptionimg', 'products_highlightimg', 'products_about_us', 'products_special_offer', 'products_voucher_note', 'products_contact', 'main_categories', 'product_cover_img', 'type_form', 'main_sub_categories1', 'main_sub_categories2', 'main_sub_categories3', 'main_sub_categories4', 'main_sub_categories5', 'products_main_categories', 'products_main_sub_categories1', 'products_main_sub_categories2', 'products_main_sub_categories3', 'products_main_sub_categories4', 'products_main_sub_categories5', 'products_tage', 'plan_img', 'id', 'products_id', 'GlobalModel'));
        }else{
            return view('product.editproduct', compact('products', 'product_type', 'products_plans', 'currency_uob', 'products_desciptionimg', 'products_highlightimg', 'products_about_us', 'products_special_offer', 'products_voucher_note', 'products_contact', 'main_categories', 'product_cover_img', 'type_form', 'main_sub_categories1', 'main_sub_categories2', 'main_sub_categories3', 'main_sub_categories4', 'main_sub_categories5', 'products_main_categories', 'products_main_sub_categories1', 'products_main_sub_categories2', 'products_main_sub_categories3', 'products_main_sub_categories4', 'products_main_sub_categories5', 'products_tage'));

        }




    }

    public function post_editproduct(Request $request)
    {
        $products_id = $request->products_id;

        $validatedData = $request->validate([
            'tags' => 'nullable|string', // Tags จะถูกส่งเป็น JSON string
            'product_name' => 'required|unique:products,product_name,' . $products_id . ',products_id',  // ยกเว้น ID ปัจจุบัน
        ], [
            'product_name.unique' => 'ชื่อสินค้านี้มีอยู่ในระบบแล้ว',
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
            $userId = auth()->id();


            $product_name = $request->product_name;
            $group_product = $request->group_product;
            $product_type_id = $request->product_type_name;
            $type_form = $request->type_form;
            $promotion_start_date = $request->promotion_start_date;
            $promotion_start_time = $request->promotion_start_time;
            $promotion_end_date = $request->promotion_end_date;
            $promotion_end_time = $request->promotion_end_time;
            $desciption_name = $request->desciption_text;
            $highlight_name = $request->highlight_text;
            $about_us_name = $request->about_us_text;
            $special_offer_name = $request->special_offer_text;
            $voucher_note_name = $request->voucher_note_text;
            $contact_name = $request->contact_text;
            $product_return_name = $request->product_return_name;
            $product_return_policy_name = $request->product_return_policy_name;
            $company = $request->company;
            $plans = json_decode($request->input('plans'), true);
            $group_product = $request->input('group_product', []);
            $selectArray = json_decode($request->selectArray, true);
            $json_data = json_decode($request->planArray, true);
            $product_main_sub_categories1 = $request->input('product_main_sub_categories1', []);
            $product_main_sub_categories2 = $request->input('product_main_sub_categories2', []);
            $product_main_sub_categories3 = $request->input('product_main_sub_categories3', []);
            $product_main_sub_categories4 = $request->input('product_main_sub_categories4', []);
            $product_main_sub_categories5 = $request->input('product_main_sub_categories5', []);



            $deletedCoverImageIds = $request->input('deletedCoverImageIds');
            $deletedDescriptionImageIds = $request->input('deletedDescriptionImageIds');
            $deletedHighlightImageIds = $request->input('deletedHighlightImageIds');
            $deletedAboutUsImageIds = $request->input('deletedAboutUsImageIds');
            $deletedSpecialOfferImageIds = $request->input('deletedSpecialOfferImageIds');
            $deletedVoucherNoteImageIds = $request->input('deletedVoucherNoteImageIds');
            $deletedContactImageIds = $request->input('deletedContactImageIds');

            $coverimg = $request->file('coverimg');
            $desciptionimg = $request->file('desciptionimg');
            $highlightimg = $request->file('highlightimg');
            $about_us = $request->file('about_us');
            $special_offer = $request->file('special_offer');
            $voucher_note = $request->file('voucher_note');
            $contact = $request->file('contact');

            $update_products = Products::find($products_id);
            $update_products->product_name = $product_name;
            $update_products->product_params = $slug;
            $update_products->product_type_id = $product_type_id;
            $update_products->type_form_linktivity = $type_form;
            $update_products->promotion_start_date = $promotion_start_date;
            $update_products->promotion_start_time = $promotion_start_time;
            $update_products->promotion_end_date = $promotion_end_date;
            $update_products->promotion_end_time = $promotion_end_time;
            $update_products->desciption_name = $desciption_name;
            $update_products->highlight_name = $highlight_name;
            $update_products->about_us_name = $about_us_name;
            $update_products->special_offer_name = $special_offer_name;
            $update_products->voucher_note_name = $voucher_note_name;
            $update_products->contact_name = $contact_name;
            $update_products->product_return_name = $product_return_name;
            $update_products->product_return_policy_name = $product_return_policy_name;
            // Check if company column exists before trying to save
            if (Schema::hasColumn('products', 'company')) {
                $update_products->company = $company;
            }

            $update_products->desciption_name_title = $request->input('desciption_name_title');
            $update_products->highlight_name_title = $request->input('highlight_name_title');
            $update_products->about_us_name_title = $request->input('about_us_name_title');
            $update_products->special_offer_name_title = $request->input('special_offer_name_title');
            $update_products->voucher_note_name_title = $request->input('voucher_note_name_title');
            $update_products->contact_name_title = $request->input('contact_name_title');
            $update_products->product_return_name_title = $request->input('product_return_name_title');
            $update_products->product_return_policy_name_title = $request->input('product_return_policy_name_title');
            $update_products->promotion_type = $request->input('promotion_type');
            if (!empty($selectArray) && !empty($json_data)) {
                $update_products->json_select = json_encode($selectArray);
            }
            $update_products->user_id_update = $userId;
            $update_products->save();

            // Update tags
            if ($request->tags) {
                // ลบ tags เก่าทั้งหมด
                ProductsTage::where('products_id', $products_id)->delete();

                // แปลง tags เป็น array
                $tags = json_decode($request->tags, true);

                foreach ($tags as $tag) {
                    // ตรวจสอบว่ามี tag อยู่ในตาราง tags หรือไม่ ถ้าไม่มีให้สร้างใหม่
                    $existingTag = Tags::firstOrCreate(['name' => $tag]);

                    // เพิ่ม tag เข้าไปใน products_tage
                    $products_tage = new ProductsTage();
                    $products_tage->products_id = $products_id;  // ใช้ $products_id ที่ถูกต้อง
                    $products_tage->tags_id = $existingTag->tags_id;  // ใส่ tags_id ที่ได้จากการสร้างหรือหา tag
                    $products_tage->save();
                }
            }


            if ($plans) {
                foreach ($plans as $plan) {
                    // Example assuming you have a Plan model
                    $newPlan = Products_Plans::find($plan['plans_id']);
                    $newPlan->products_id = $products_id;
                    $newPlan->day = $plan['plans'];
                    $newPlan->name = $plan['planTypes'];

                    // Check if category column exists before trying to save
                    if (Schema::hasColumn('products_plans', 'category')) {
                        $newPlan->category = $plan['categoryValue'];
                    }

                    $newPlan->original_amount = $plan['originalAmount'];
                    $newPlan->initial_price = $plan['initialPrice'];
                    $newPlan->price = $plan['prices'];
                    $newPlan->flash_sale_price = $plan['flash_sale_price'];
                    $newPlan->promotion_type = $plan['promotion_type'];
                    $newPlan->save();
                }
            }

            Log::info('Select Array:', ['selectArray' => $selectArray]);
            Log::info('JSON Data:', ['json_data' => $json_data]);
            if (!empty($selectArray) && !empty($json_data)) {
                // Iterate through the JSON data to process plans

                Products_Plans::where('products_id', $products_id)
                    ->whereNotIn('name', array_column($json_data, 'name'))  // Delete plans where name does not match
                    ->whereNotIn('json_data', array_map(function ($item) {
                        return json_encode($item['list']);  // Encode the list from json_data to compare
                    }, $json_data)) // Compare against the JSON encoded value of 'list'
                    ->delete();

                foreach ($json_data as $key => $value) {
                    Log::info('JSON Data Value:', ['json_data value' => $value]);

                    // Check if a record with the same 'name' and 'json_data' exists
                    $existingPlan = Products_Plans::where('products_id', $products_id)
                        ->where('name', $value['name'])
                        // ->where('json_data', json_encode($value['list']))
                        ->first();

                    if ($existingPlan) {
                        Log::info('existingPlan:', ['existingPlan' => $existingPlan]);
                        // If the plan exists, update it
                        $existingPlan->day = json_encode($value['list']);
                        $existingPlan->json_data = json_encode($value['list']);
                        $existingPlan->original_amount = $value['yen'];
                        $existingPlan->initial_price = $value['normal'];
                        $existingPlan->price = $value['promo'];
                        $existingPlan->flash_sale_price = $value['flashsale'];
                        $existingPlan->promotion_type = $value['promotion_type'];
                        $existingPlan->deleted_at = null;

                        $existingPlan->save();
                    } else {
                        Log::info('newPlan:', ['newPlan' => $value]);
                        // Insert the new plan
                        $plan = new Products_Plans();
                        $plan->products_id = $products_id;
                        $plan->name = $value['name'];
                        $plan->day = json_encode($value['list']);
                        $plan->json_data = json_encode($value['list']);
                        $plan->original_amount = $value['yen'];
                        $plan->initial_price = $value['normal'];
                        $plan->price = $value['promo'];
                        $plan->flash_sale_price = $value['flashsale'];
                        $plan->promotion_type = $value['promotion_type'];
                        $plan->deleted_at = null;
                        $plan->save();

                        Log::info('Inserting new plan:', [
                            'products_id' => $plan->products_id,
                            'name' => $plan->name,
                            'json_data' => $plan->json_data,
                            'original_amount' => $plan->original_amount,
                            'initial_price' => $plan->initial_price,
                            'price' => $plan->price,
                            'flash_sale_price' => $plan->flash_sale_price,
                            'deleted_at' => $plan->deleted_at,
                        ]);
                    }
                }

                //ดำเนิดการกับ list products
                ListProducts::where('products_id', $products_id)
                    ->where('products_plans_id', '!=', 0)
                    ->delete();

                $addedCustomizePlans = Products_Plans::where('products.products_id', $products_id)
                    ->join('products', 'products.products_id', '=', 'products_plans.products_id')
                    ->whereNull('products_plans.deleted_at')
                    ->select('products_plans.*', 'products_plans.name', 'products.code_products') // select needed fields
                    ->get();

                $count = 1;

                foreach ($addedCustomizePlans as $item) {
                    ListProducts::create([
                        'products_id' => $item->products_id,
                        'products_plans_id' => $item->products_plans_id,
                        'name_product' => $item->name,
                        'code_products' => $item->code_products,
                        'code_products_plans' => $item->code_products . '-' . $count,
                        'status' => 1,
                    ]);

                    $count++;
                }
            }

            $id_list = [];

            if ($group_product) {
                foreach ($group_product as $name) {
                    // Add the name (ID) to the $id_list array
                    $id_list[] = $name;

                    // Retrieve the main category by ID
                    $main_categories = MainCategories::find($name);

                    if ($main_categories) {
                        // Check if the product-main category combination exists
                        $product_main_category = ProductsMainCategories::where('products_id', $products_id)
                            ->where('main_categories_id', $name)
                            ->first();

                        if ($product_main_category) {
                        } else {
                            // If it doesn't exist, create a new entry
                            $product_main_category = new ProductsMainCategories();
                            $product_main_category->products_id = $products_id;
                            $product_main_category->main_categories_id = $name;
                            $product_main_category->discount = $main_categories->discount;
                        }

                        // Save the entry
                        $product_main_category->save();
                    }
                }

                // Ensure $id_list is not empty before using it in the query
                if (!empty($id_list)) {
                    // Delete the entries not in the id_list
                    ProductsMainCategories::where('products_id', $products_id)
                        ->whereNotIn('main_categories_id', $id_list)
                        ->delete();
                }
            }

            if ($product_main_sub_categories1) {
                $products_main_sub_categories1 = ProductsMainSubCategories1::where('products_id', $products_id)->delete();
                foreach ($product_main_sub_categories1 as $key => $name) {
                    $products_main_sub_categories1 = new ProductsMainSubCategories1();
                    $products_main_sub_categories1->products_id = $products_id;
                    $products_main_sub_categories1->main_sub_categories1_id = $name;
                    $products_main_sub_categories1->save();
                }
            } else {
                $products_main_sub_categories1 = ProductsMainSubCategories1::where('products_id', $products_id)->delete();
            }

            if ($product_main_sub_categories2) {
                ProductsMainSubCategories2::where('products_id', $products_id)->delete();

                // สมมติว่าตัวแปร $product_main_sub_categories2 เป็น array หรือ collection ของข้อมูล
                foreach ($product_main_sub_categories2 as $key => $name) {
                    $newProductMainSubCategory = new ProductsMainSubCategories2();
                    $newProductMainSubCategory->products_id = $products_id;
                    $newProductMainSubCategory->main_sub_categories2_id = $name;
                    $newProductMainSubCategory->save();
                }
            } else {
                ProductsMainSubCategories2::where('products_id', $products_id)->delete();
            }

            if ($product_main_sub_categories3) {
                ProductsMainSubCategories3::where('products_id', $products_id)->delete();
                foreach ($product_main_sub_categories3 as $key => $name) {
                    $products_main_sub_categories3 = new ProductsMainSubCategories3();
                    $products_main_sub_categories3->products_id = $products_id;
                    $products_main_sub_categories3->main_sub_categories3_id = $name;
                    $products_main_sub_categories3->save();
                }
            } else {
                ProductsMainSubCategories3::where('products_id', $products_id)->delete();
            }

            if ($product_main_sub_categories4) {
                ProductsMainSubCategories4::where('products_id', $products_id)->delete();
                foreach ($product_main_sub_categories4 as $key => $name) {
                    $products_main_sub_categories4 = new ProductsMainSubCategories4();
                    $products_main_sub_categories4->products_id = $products_id;
                    $products_main_sub_categories4->main_sub_categories4_id = $name;
                    $products_main_sub_categories4->save();
                }
            } else {
                ProductsMainSubCategories4::where('products_id', $products_id)->delete();
            }


            if ($product_main_sub_categories5) {
                ProductsMainSubCategories5::where('products_id', $products_id)->delete();
                foreach ($product_main_sub_categories5 as $key => $name) {
                    $products_main_sub_categories5 = new ProductsMainSubCategories5();
                    $products_main_sub_categories5->products_id = $products_id;
                    $products_main_sub_categories5->main_sub_categories5_id = $name;
                    $products_main_sub_categories5->save();
                }
            } else {
                ProductsMainSubCategories5::where('products_id', $products_id)->delete();
            }

            if ($deletedCoverImageIds) {
                foreach ($deletedCoverImageIds as $key => $name) {
                    $product_cover_img = ProductCoverImg::find($name);
                    $imagePath = str_replace('/storage/img/coverimg/', 'img/coverimg/', $product_cover_img->url_img);
                    if (Storage::disk('public')->exists($imagePath)) {
                        Storage::disk('public')->delete($imagePath);
                    }
                    $product_cover_img->delete();
                }
            }

            if ($deletedDescriptionImageIds) {
                foreach ($deletedDescriptionImageIds as $key => $name) {
                    $product_Description = ProductsDesciptionimg::find($name);
                    $imagePath = str_replace('/storage/img/desciptionimg/', 'img/desciptionimg/', $product_Description->url_img);
                    if (Storage::disk('public')->exists($imagePath)) {
                        Storage::disk('public')->delete($imagePath);
                    }
                    $product_Description->delete();
                }
            }

            if ($deletedHighlightImageIds) {
                foreach ($deletedHighlightImageIds as $key => $name) {
                    $product_Highlight = ProductsHighlightimg::find($name);
                    $imagePath = str_replace('/storage/img/highlightimg/', 'img/highlightimg/', $product_Highlight->url_img);
                    if (Storage::disk('public')->exists($imagePath)) {
                        Storage::disk('public')->delete($imagePath);
                    }
                    $product_Highlight->delete();
                }
            }

            if ($deletedAboutUsImageIds) {
                foreach ($deletedAboutUsImageIds as $key => $name) {
                    $product_AboutUs = ProductsAboutus::find($name);
                    $imagePath = str_replace('/storage/img/aboutusimg/', 'img/aboutusimg/', $product_AboutUs->url_img);
                    if (Storage::disk('public')->exists($imagePath)) {
                        Storage::disk('public')->delete($imagePath);
                    }
                    $product_AboutUs->delete();
                }
            }

            if ($deletedSpecialOfferImageIds) {
                foreach ($deletedSpecialOfferImageIds as $key => $name) {
                    $product_SpecialOffer = ProductsSpecialOffer::find($name);
                    $imagePath = str_replace('/storage/img/Specialofferimg/', 'img/Specialofferimg/', $product_SpecialOffer->url_img);
                    if (Storage::disk('public')->exists($imagePath)) {
                        Storage::disk('public')->delete($imagePath);
                    }
                    $product_SpecialOffer->delete();
                }
            }

            if ($deletedVoucherNoteImageIds) {
                foreach ($deletedVoucherNoteImageIds as $key => $name) {
                    $product_VoucherNote = ProductsVoucherNote::find($name);
                    $imagePath = str_replace('/storage/img/Vouchernoteimg/', 'img/Vouchernoteimg/', $product_VoucherNote->url_img);
                    if (Storage::disk('public')->exists($imagePath)) {
                        Storage::disk('public')->delete($imagePath);
                    }
                    $product_VoucherNote->delete();
                }
            }

            if ($deletedContactImageIds) {
                foreach ($deletedContactImageIds as $key => $name) {
                    $product_Contact = ProductsContact::find($name);
                    $imagePath = str_replace('/storage/img/contactimg/', 'img/contactimg/', $product_Contact->url_img);
                    if (Storage::disk('public')->exists($imagePath)) {
                        Storage::disk('public')->delete($imagePath);
                    }
                    $product_Contact->delete();
                }
            }

            if ($request->hasFile('coverimg')) {
                foreach ($coverimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/coverimg', 'public');
                        $imagePath = str_replace('img/coverimg/', '/storage/img/coverimg/', $imagePath);
                        $products_desciptionimg = new ProductCoverImg();
                        $products_desciptionimg->products_id = $products_id;
                        $products_desciptionimg->url_img = $imagePath;
                        $products_desciptionimg->save();
                    }
                }
            }


            if ($request->hasFile('desciptionimg')) {
                foreach ($desciptionimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/desciptionimg', 'public');
                        $imagePath = str_replace('img/desciptionimg/', '/storage/img/desciptionimg/', $imagePath);
                        $products_desciptionimg = new ProductsDesciptionimg();
                        $products_desciptionimg->products_id = $products_id;
                        $products_desciptionimg->url_img = $imagePath;
                        $products_desciptionimg->save();
                    }
                }
            }

            if ($request->hasFile('highlightimg')) {
                foreach ($highlightimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/highlightimg', 'public');
                        $imagePath = str_replace('img/highlightimg/', '/storage/img/highlightimg/', $imagePath);
                        $products_highlightimg = new ProductsHighlightimg();
                        $products_highlightimg->products_id = $products_id;
                        $products_highlightimg->url_img = $imagePath;
                        $products_highlightimg->save();
                    }
                }
            }

            if ($request->hasFile('about_us')) {
                foreach ($about_us as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/aboutusimg', 'public');
                        $imagePath = str_replace('img/aboutusimg/', '/storage/img/aboutusimg/', $imagePath);
                        $products_about_us = new ProductsAboutus();
                        $products_about_us->products_id = $products_id;
                        $products_about_us->url_img = $imagePath;
                        $products_about_us->save();
                    }
                }
            }

            if ($request->hasFile('special_offer')) {
                foreach ($special_offer as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/Specialofferimg', 'public');
                        $imagePath = str_replace('img/Specialofferimg/', '/storage/img/Specialofferimg/', $imagePath);
                        $products_special_offer = new ProductsSpecialOffer();
                        $products_special_offer->products_id = $products_id;
                        $products_special_offer->url_img = $imagePath;
                        $products_special_offer->save();
                    }
                }
            }

            if ($request->hasFile('voucher_note')) {
                foreach ($voucher_note as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/Vouchernoteimg', 'public');
                        $imagePath = str_replace('img/Vouchernoteimg/', '/storage/img/Vouchernoteimg/', $imagePath);
                        $products_voucher_note = new ProductsVoucherNote();
                        $products_voucher_note->products_id = $products_id;
                        $products_voucher_note->url_img = $imagePath;
                        $products_voucher_note->save();
                    }
                }
            }

            if ($request->hasFile('contact')) {
                foreach ($contact as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/contactimg', 'public');
                        $imagePath = str_replace('img/contactimg/', '/storage/img/contactimg/', $imagePath);
                        $products_contact = new ProductsContact();
                        $products_contact->products_id = $products_id;
                        $products_contact->url_img = $imagePath;
                        $products_contact->save();
                    }
                }
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }

    public function post_update_status(Request $request)
    {
        $productId = $request->productId;
        $status = $request->status;
        $status_product = 0;

        if ($status == "Online") {
            $status_product = 1;
        }

        $upadete = Products::find($productId);
        $upadete->status = $status_product;
        $upadete->save();

        return response()->json(['message' => 'Form submitted successfully']);
    }

    public function post_update_statustomaster(Request $request)
    {
        $productId = $request->productId;
        $status = $request->status;
        $status_product = 0;

        if ($status == "Online") {
            $status_product = 1;
        }

        $upadete = Products::find($productId);
        $upadete->status_confirm = $status_product;
        $upadete->save();

        return response()->json(['message' => 'Form submitted successfully']);
    }

    public function dashboardnta(Request $request)
    {
        $search = $request->search;

        $nta =  NTA::where('status', 1)->where('status_addproduct', 0);
        if ($search != null) {
            $nta = $nta->where('name', 'like', '%' . $search . '%');
        }

        $countnta = $nta->count();
        $nta = $nta->paginate(20);
        return view('product.nta.dashboard', compact('search', 'nta', 'countnta'));
    }

    public function addproductnta($id, Request $request)
    {
        $partner_id = $request->partner_id;
        $partner = Partner::find($partner_id);
        $product_type = ProductType::where('partner_id', $partner_id)->get();
        $product = NTA::where('id_index', $id)->get();
        $product_plan = NTAPlans::where('id_index', $id)->get();

        $GlobalModel = new GlobalModel();

        // ดึงข้อมูล tags ที่เชื่อมโยงกับ products
        $products_tage = DB::table('products_tage')
            ->join('tags', 'tags.tags_id', '=', 'products_tage.tags_id')
            ->where('products_tage.products_id', $id)
            ->pluck('tags.name'); // ดึงชื่อ tag แทน

        $currency_uob = CurrencyUob::find(1);
        $groupproduct = GroupProduct::all();
        $type_form = FormProduct::whereIn('form_product_id', [8, 10])->get();

        $main_categories = MainCategories::all();
        $main_sub_categories1 = MainSubCategories1::all();
        $main_sub_categories2 = MainSubCategories2::all();
        $main_sub_categories3 = MainSubCategories3::all();
        $main_sub_categories4 = MainSubCategories4::all();
        $main_sub_categories5 = MainSubCategories5::all();


        return view('product.nta.addproduct', compact('id', 'partner', 'product_type', 'product', 'product_plan', 'currency_uob', 'groupproduct', 'type_form', 'main_categories', 'main_sub_categories1', 'main_sub_categories2', 'main_sub_categories3', 'main_sub_categories4', 'main_sub_categories5', 'products_tage'));
    }

    public function post_addproductnta(Request $request)
    {
        $userId = auth()->id();
        $validatedData = $request->validate([
            'id_api' => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    $existingProduct = Products::where('id_api', $value)
                        ->where('source', "nta")
                        ->first();
                    if ($existingProduct) {
                        $fail('คุณได้เพิ่มสินค้านี้เข้าไปในระบบแล้ว'); // Custom error message
                    }
                },
            ],
            'product_name' => 'required|unique:products,product_name',
        ], [
            'product_name.unique' => 'ชื่อสินค้านี้มีอยู่ในระบบแล้ว', // Error message for duplicate product_name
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
            $product_type_id = $request->product_type_name;
            $type_form = $request->type_form;
            $promotion_start_date = $request->promotion_start_date;
            $promotion_start_time = $request->promotion_start_time;
            $promotion_end_date = $request->promotion_end_date;
            $promotion_end_time = $request->promotion_end_time;
            $desciption_name = $request->desciption_text;
            $highlight_name = $request->highlight_text;
            $about_us_name = $request->about_us_text;
            $special_offer_name = $request->special_offer_text;
            $voucher_note_name = $request->voucher_note_text;
            $contact_name = $request->contact_text;
            $product_return_name = $request->product_return_name;
            $product_return_policy_name = $request->product_return_policy_name;
            $coverimg = $request->file('coverimg');
            $desciptionimg = $request->file('desciptionimg');
            $highlightimg = $request->file('highlightimg');
            $about_us = $request->file('about_us');
            $special_offer = $request->file('special_offer');
            $voucher_note = $request->file('voucher_note');
            $contact = $request->file('contact');
            $plans = json_decode($request->input('plans'), true);

            $group_product = $request->input('group_product', []);
            $product_main_sub_categories1 = $request->input('product_main_sub_categories1', []);
            $product_main_sub_categories2 = $request->input('product_main_sub_categories2', []);
            $product_main_sub_categories3 = $request->input('product_main_sub_categories3', []);
            $product_main_sub_categories4 = $request->input('product_main_sub_categories4', []);
            $product_main_sub_categories5 = $request->input('product_main_sub_categories5', []);

            $product = new Products();
            $product->id_api = $id_api;
            $product->product_name = $product_name;
            $product->product_params = $slug;
            $product->product_type_id = $product_type_id;
            $product->type_form_linktivity = $type_form;
            $product->promotion_start_date = $promotion_start_date;
            $product->promotion_start_time = $promotion_start_time;
            $product->promotion_end_date = $promotion_end_date;
            $product->promotion_end_time = $promotion_end_time;
            $product->desciption_name = $desciption_name;
            $product->highlight_name = $highlight_name;
            $product->about_us_name = $about_us_name;
            $product->special_offer_name = $special_offer_name;
            $product->voucher_note_name = $voucher_note_name;
            $product->contact_name = $contact_name;
            $product->product_return_name =  $product_return_name;
            $product->product_return_policy_name =  $product_return_policy_name;

            $product->desciption_name_title =  $request->input('desciption_name_title');
            $product->highlight_name_title =  $request->input('highlight_name_title');
            $product->about_us_name_title =  $request->input('about_us_name_title');
            $product->special_offer_name_title =  $request->input('special_offer_name_title');
            $product->voucher_note_name_title =  $request->input('voucher_note_name_title');
            $product->contact_name_title =  $request->input('contact_name_title');
            $product->product_return_name_title =  $request->input('product_return_name_title');
            $product->product_return_policy_name_title =  $request->input('product_return_policy_name_title');

            $product->status = 1;
            $product->user_id_created =  $userId;
            $product->source =  "nta";

            if ($promotion_start_date != null && $promotion_start_time != null && $promotion_end_date != null && $promotion_end_time != null) {
                $product->promotion_state = 1;
            }

            $product_type = ProductType::find($product_type_id);
            $code = "JP" . $product_type->short_type;
            $code_products = $GlobalModel->get_code_products($code);
            $product->code_products = $code_products;

            $product->save();

            $products_id = $product->products_id;

            if ($request->tags) {
                // แปลง tags เป็น array
                $tags = json_decode($request->tags, true);

                foreach ($tags as $tag) {
                    // ตรวจสอบว่ามี tag อยู่ในตาราง tags หรือไม่ ถ้าไม่มีให้สร้างใหม่
                    $existingTag = Tags::firstOrCreate(['name' => $tag]);

                    // เพิ่ม tag เข้าไปใน products_tage
                    $products_tage = new ProductsTage();
                    $products_tage->products_id = $products_id;  // ใช้ $products_id ที่ถูกต้อง
                    $products_tage->tags_id = $existingTag->tags_id;  // ใส่ tags_id ที่ได้จากการสร้างหรือหา tag
                    $products_tage->save();
                }
            }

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
                    // Example assuming you have a Plan model
                    $newPlan = new Products_Plans();
                    $newPlan->products_id = $product->products_id;
                    $newPlan->day = $plan['plans'];
                    $newPlan->nta_plans_id = $plan['nta_plans_id'];
                    $newPlan->name = $plan['plans_type_ad'];
                    $newPlan->original_amount = $plan['ordinary_ad'];
                    $newPlan->initial_price = $plan['initial_price_ad'];
                    $newPlan->price = $plan['price_ad'];
                    $newPlan->flash_sale_price = $plan['flash_sale_price_ad'];
                    $newPlan->save();

                    $code_products_plans = $GlobalModel->get_code_products_plans($code_products);
                    $list_products_plans = new ListProducts();
                    $list_products_plans->products_id = $product->products_id;
                    $list_products_plans->products_plans_id = $newPlan->products_plans_id;
                    $list_products_plans->name_product = $plan['plans'] . " {" . $plan['plans_type_ad'] . "}";
                    $list_products_plans->code_products = $code_products;
                    $list_products_plans->code_products_plans = $code_products_plans;
                    $list_products_plans->status = 1;
                    $list_products_plans->save();

                    $newPlanch = new Products_Plans();
                    $newPlanch->products_id = $product->products_id;
                    $newPlanch->day = $plan['plans'];
                    $newPlanch->name = $plan['plans_type_ch'];
                    $newPlanch->nta_plans_id = $plan['nta_plans_id'];
                    $newPlanch->original_amount = $plan['ordinary_ch'];
                    $newPlanch->initial_price = $plan['initial_price_ch'];
                    $newPlanch->price = $plan['price_ch'];
                    $newPlanch->flash_sale_price = $plan['flash_sale_price_ch'];
                    $newPlanch->save();

                    $code_products_plans = $GlobalModel->get_code_products_plans($code_products);
                    $list_products_plans = new ListProducts();
                    $list_products_plans->products_id = $product->products_id;
                    $list_products_plans->products_plans_id = $newPlanch->products_plans_id;
                    $list_products_plans->name_product = $plan['plans'] . " {" . $plan['plans_type_ch'] . "}";
                    $list_products_plans->code_products = $code_products;
                    $list_products_plans->code_products_plans = $code_products_plans;
                    $list_products_plans->status = 1;
                    $list_products_plans->save();
                }
            }

            if ($group_product) {
                foreach ($group_product as $key => $name) {
                    $main_categories = MainCategories::find($name);

                    if ($main_categories) {
                        $products_main_categories = new ProductsMainCategories();
                        $products_main_categories->products_id = $product->products_id;
                        $products_main_categories->main_categories_id = $name;
                        $products_main_categories->save();
                    }
                }
            }

            if ($product_main_sub_categories1) {
                $products_main_sub_categories1 = ProductsMainSubCategories1::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories1 as $key => $name) {
                    $products_main_sub_categories1 = new ProductsMainSubCategories1();
                    $products_main_sub_categories1->products_id = $product->products_id;
                    $products_main_sub_categories1->main_sub_categories1_id = $name;
                    $products_main_sub_categories1->save();
                }
            }

            if ($product_main_sub_categories2) {
                $products_main_sub_categories2 = ProductsMainSubCategories2::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories2 as $key => $name) {
                    $products_main_sub_categories2 = new ProductsMainSubCategories2();
                    $products_main_sub_categories2->products_id = $product->products_id;
                    $products_main_sub_categories2->main_sub_categories2_id = $name;
                    $products_main_sub_categories2->save();
                }
            }

            if ($product_main_sub_categories3) {
                $products_main_sub_categories3 = ProductsMainSubCategories3::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories3 as $key => $name) {
                    $products_main_sub_categories3 = new ProductsMainSubCategories3();
                    $products_main_sub_categories3->products_id = $product->products_id;
                    $products_main_sub_categories3->main_sub_categories3_id = $name;
                    $products_main_sub_categories3->save();
                }
            }

            if ($product_main_sub_categories4) {
                $products_main_sub_categories4 = ProductsMainSubCategories4::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories4 as $key => $name) {
                    $products_main_sub_categories4 = new ProductsMainSubCategories4();
                    $products_main_sub_categories4->products_id = $product->products_id;
                    $products_main_sub_categories4->main_sub_categories4_id = $name;
                    $products_main_sub_categories4->save();
                }
            }

            if ($product_main_sub_categories5) {
                $products_main_sub_categories5 = ProductsMainSubCategories5::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories5 as $key => $name) {
                    $products_main_sub_categories5 = new ProductsMainSubCategories5();
                    $products_main_sub_categories5->products_id = $product->products_id;
                    $products_main_sub_categories5->main_sub_categories5_id = $name;
                    $products_main_sub_categories5->save();
                }
            }

            if ($request->hasFile('coverimg')) {
                foreach ($coverimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/coverimg', 'public');
                        $imagePath = str_replace('img/coverimg/', '/storage/img/coverimg/', $imagePath);
                        $products_desciptionimg = new ProductCoverImg();
                        $products_desciptionimg->products_id = $product->products_id;
                        $products_desciptionimg->url_img = $imagePath;
                        $products_desciptionimg->save();
                    }
                }
            }


            if ($request->hasFile('desciptionimg')) {
                foreach ($desciptionimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/desciptionimg', 'public');
                        $imagePath = str_replace('img/desciptionimg/', '/storage/img/desciptionimg/', $imagePath);
                        $products_desciptionimg = new ProductsDesciptionimg();
                        $products_desciptionimg->products_id = $product->products_id;
                        $products_desciptionimg->url_img = $imagePath;
                        $products_desciptionimg->save();
                    }
                }
            }

            if ($request->hasFile('highlightimg')) {
                foreach ($highlightimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/highlightimg', 'public');
                        $imagePath = str_replace('img/highlightimg/', '/storage/img/highlightimg/', $imagePath);
                        $products_highlightimg = new ProductsHighlightimg();
                        $products_highlightimg->products_id = $product->products_id;
                        $products_highlightimg->url_img = $imagePath;
                        $products_highlightimg->save();
                    }
                }
            }

            if ($request->hasFile('about_us')) {
                foreach ($about_us as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/aboutusimg', 'public');
                        $imagePath = str_replace('img/aboutusimg/', '/storage/img/aboutusimg/', $imagePath);
                        $products_about_us = new ProductsAboutus();
                        $products_about_us->products_id = $product->products_id;
                        $products_about_us->url_img = $imagePath;
                        $products_about_us->save();
                    }
                }
            }

            if ($request->hasFile('special_offer')) {
                foreach ($special_offer as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/Specialofferimg', 'public');
                        $imagePath = str_replace('img/Specialofferimg/', '/storage/img/Specialofferimg/', $imagePath);
                        $products_special_offer = new ProductsSpecialOffer();
                        $products_special_offer->products_id = $product->products_id;
                        $products_special_offer->url_img = $imagePath;
                        $products_special_offer->save();
                    }
                }
            }

            if ($request->hasFile('voucher_note')) {
                foreach ($voucher_note as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/Vouchernoteimg', 'public');
                        $imagePath = str_replace('img/Vouchernoteimg/', '/storage/img/Vouchernoteimg/', $imagePath);
                        $products_voucher_note = new ProductsVoucherNote();
                        $products_voucher_note->products_id = $product->products_id;
                        $products_voucher_note->url_img = $imagePath;
                        $products_voucher_note->save();
                    }
                }
            }

            if ($request->hasFile('contact')) {
                foreach ($contact as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/contactimg', 'public');
                        $imagePath = str_replace('img/contactimg/', '/storage/img/contactimg/', $imagePath);
                        $products_contact = new ProductsContact();
                        $products_contact->products_id = $product->products_id;
                        $products_contact->url_img = $imagePath;
                        $products_contact->save();
                    }
                }
            }

            $productnta = NTA::where('id_index', $id_api)->get();
            $update = NTA::find($productnta[0]->nta_id);
            $update->status_addproduct = 1;
            $update->save();

            return response()->json(['message' => 'Form submitted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }

    public function dashboardjtr(Request $request)
    {
        // Retrieve the search term from the request
        $search = $request->input('search');

        // Initialize the query for JTR
        $jtr_all = JTR::query();

        // Apply search filters if a search term is provided
        if (!empty($search)) {
            $jtr_all = $jtr_all->where(function ($query) use ($search) {
                $query->where('product_name', 'like', '%' . $search . '%')
                    ->orWhere('product_no', 'like', '%' . $search . '%');
            });
        }

        // Ensure only records with 'status_addproduct' equal to 0 are included
        $jtr_all = $jtr_all->where('status_addproduct', 0);

        // Count the total number of records after filtering
        $countjtr_all = $jtr_all->count();

        // Paginate the filtered results
        $jtr_all = $jtr_all->paginate(20);

        // Return the view with data
        return view('product.jtr.dashboard', compact('jtr_all', 'countjtr_all', 'search'));
    }

    public function addproductjtr($id, Request $request)
    {
        $jtr = JTR::find($id);
        $partner_id = $request->partner_id;
        $currency_uob = CurrencyUob::find(1);
        $partner = Partner::find($partner_id);
        $product_type = ProductType::where('partner_id', $partner_id)->get();
        $GlobalModel = new GlobalModel();

        // ดึงข้อมูล tags ที่เชื่อมโยงกับ products
        $products_tage = DB::table('products_tage')
            ->join('tags', 'tags.tags_id', '=', 'products_tage.tags_id')
            ->where('products_tage.products_id', $id)
            ->pluck('tags.name'); // ดึงชื่อ tag แทน

        $currency_uob = CurrencyUob::find(1);
        $groupproduct = GroupProduct::all();
        $type_form = FormProduct::whereIn('form_product_id', [12])->get();

        $main_categories = MainCategories::all();
        $main_sub_categories1 = MainSubCategories1::all();
        $main_sub_categories2 = MainSubCategories2::all();
        $main_sub_categories3 = MainSubCategories3::all();
        $main_sub_categories4 = MainSubCategories4::all();
        $main_sub_categories5 = MainSubCategories5::all();

        if (!$jtr) {
            return response()->json(['error' => 'Product not found'], 404);
        }
        $data = [
            'product_no' => $jtr->product_no
        ];

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post('https://api.japanallpass.com/api/products/jtr_get_price', $data);

            if ($response->failed()) {
                return response()->json(['error' => 'Failed to fetch product price'], 500);
            }

            $responseData = $response->json();
            $plan = [];
            $count = 0;
            foreach ($responseData['data'] as $entry) {
                if ($count >= 60) {
                    break;
                }
                $plan[] = [
                    'date' => $entry['date'],
                    'marketPrice' => $entry['marketPrice'],
                    'initial_price' => $entry['marketPrice'] * $currency_uob->price_thb,
                    'remainNum' => $entry['remainNum']
                ];
                $count++;
            }


            return view('product.jtr.addproduct', compact('id', 'partner', 'product_type', 'jtr', 'plan', 'groupproduct', 'type_form', 'main_categories', 'main_sub_categories1', 'main_sub_categories2', 'main_sub_categories3', 'main_sub_categories4', 'main_sub_categories5', 'products_tage'));


            dd($plan);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch product price', 'details' => $e->getMessage()], 500);
        }
    }

    public function post_addproductjtr(Request $request)
    {
        $userId = auth()->id();

        $validatedData = $request->validate([
            'id_api' => 'required|unique:products,id_api',
            'product_name' => 'required|unique:products,product_name',  // เพิ่มการตรวจสอบไม่ให้ชื่อซ้ำ
        ], [
            'id_api.unique' => 'คุณได้เพิ่มสินค้านี้เข้าไปในระบบเเล้ว',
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
            $product_type_id = $request->product_type_name;
            $type_form = $request->type_form;
            $promotion_start_date = $request->promotion_start_date;
            $promotion_start_time = $request->promotion_start_time;
            $promotion_end_date = $request->promotion_end_date;
            $promotion_end_time = $request->promotion_end_time;
            $desciption_name = $request->desciption_text;
            $highlight_name = $request->highlight_text;
            $about_us_name = $request->about_us_text;
            $special_offer_name = $request->special_offer_text;
            $voucher_note_name = $request->voucher_note_text;
            $contact_name = $request->contact_text;
            $product_return_name = $request->product_return_name;
            $product_return_policy_name = $request->product_return_policy_name;
            $coverimg = $request->file('coverimg');
            $desciptionimg = $request->file('desciptionimg');
            $highlightimg = $request->file('highlightimg');
            $about_us = $request->file('about_us');
            $special_offer = $request->file('special_offer');
            $voucher_note = $request->file('voucher_note');
            $contact = $request->file('contact');
            $plans = json_decode($request->input('plans'), true);

            $group_product = $request->input('group_product', []);
            $product_main_sub_categories1 = $request->input('product_main_sub_categories1', []);
            $product_main_sub_categories2 = $request->input('product_main_sub_categories2', []);
            $product_main_sub_categories3 = $request->input('product_main_sub_categories3', []);
            $product_main_sub_categories4 = $request->input('product_main_sub_categories4', []);
            $product_main_sub_categories5 = $request->input('product_main_sub_categories5', []);

            $product = new Products();
            $product->id_api = $id_api;
            $product->product_name = $product_name;
            $product->product_params = $slug;
            $product->product_type_id = $product_type_id;
            $product->type_form_linktivity = $type_form;
            $product->promotion_start_date = $promotion_start_date;
            $product->promotion_start_time = $promotion_start_time;
            $product->promotion_end_date = $promotion_end_date;
            $product->promotion_end_time = $promotion_end_time;
            $product->desciption_name = $desciption_name;
            $product->highlight_name = $highlight_name;
            $product->about_us_name = $about_us_name;
            $product->special_offer_name = $special_offer_name;
            $product->voucher_note_name = $voucher_note_name;
            $product->contact_name = $contact_name;
            $product->product_return_name =  $product_return_name;
            $product->product_return_policy_name =  $product_return_policy_name;

            $product->desciption_name_title =  $request->input('desciption_name_title');
            $product->highlight_name_title =  $request->input('highlight_name_title');
            $product->about_us_name_title =  $request->input('about_us_name_title');
            $product->special_offer_name_title =  $request->input('special_offer_name_title');
            $product->voucher_note_name_title =  $request->input('voucher_note_name_title');
            $product->contact_name_title =  $request->input('contact_name_title');
            $product->product_return_name_title =  $request->input('product_return_name_title');
            $product->product_return_policy_name_title =  $request->input('product_return_policy_name_title');

            $product->status = 1;
            $product->user_id_created =  $userId;
            $product->source =  "jtr";

            if ($promotion_start_date != null && $promotion_start_time != null && $promotion_end_date != null && $promotion_end_time != null) {
                $product->promotion_state = 1;
            }

            $product_type = ProductType::find($product_type_id);
            $code = "JP" . $product_type->short_type;
            $code_products = $GlobalModel->get_code_products($code);
            $product->code_products = $code_products;

            $product->save();

            $products_id = $product->products_id;

            if ($request->tags) {
                // แปลง tags เป็น array
                $tags = json_decode($request->tags, true);

                foreach ($tags as $tag) {
                    // ตรวจสอบว่ามี tag อยู่ในตาราง tags หรือไม่ ถ้าไม่มีให้สร้างใหม่
                    $existingTag = Tags::firstOrCreate(['name' => $tag]);

                    // เพิ่ม tag เข้าไปใน products_tage
                    $products_tage = new ProductsTage();
                    $products_tage->products_id = $products_id;  // ใช้ $products_id ที่ถูกต้อง
                    $products_tage->tags_id = $existingTag->tags_id;  // ใส่ tags_id ที่ได้จากการสร้างหรือหา tag
                    $products_tage->save();
                }
            }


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
                    // Example assuming you have a Plan model
                    $newPlan = new Products_Plans();
                    $newPlan->products_id = $product->products_id;
                    $newPlan->day = $plan['day'];
                    $newPlan->name = $plan['name'];
                    $newPlan->original_amount = $plan['original_amount'];
                    $newPlan->initial_price = $plan['initial_price'];
                    $newPlan->price = $plan['price'];
                    $newPlan->flash_sale_price = $plan['flash_sale_price'];
                    $newPlan->save();

                    // $code_products_plans = $GlobalModel->get_code_products_plans($code_products);
                    // $list_products_plans = new ListProducts();
                    // $list_products_plans->products_id = $product->products_id;
                    // $list_products_plans->products_plans_id = $newPlan->products_plans_id;
                    // $list_products_plans->name_product = $plan['day'] . " {" . $plan['name'] . "}";
                    // $list_products_plans->code_products = $code_products;
                    // $list_products_plans->code_products_plans = $code_products_plans;
                    // $list_products_plans->status = 1;
                    // $list_products_plans->save();
                }
            }

            if ($group_product) {
                foreach ($group_product as $key => $name) {
                    $main_categories = MainCategories::find($name);

                    if ($main_categories) {
                        $products_main_categories = new ProductsMainCategories();
                        $products_main_categories->products_id = $product->products_id;
                        $products_main_categories->main_categories_id = $name;
                        $products_main_categories->save();
                    }
                }
            }

            if ($product_main_sub_categories1) {
                $products_main_sub_categories1 = ProductsMainSubCategories1::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories1 as $key => $name) {
                    $products_main_sub_categories1 = new ProductsMainSubCategories1();
                    $products_main_sub_categories1->products_id = $product->products_id;
                    $products_main_sub_categories1->main_sub_categories1_id = $name;
                    $products_main_sub_categories1->save();
                }
            }

            if ($product_main_sub_categories2) {
                $products_main_sub_categories2 = ProductsMainSubCategories2::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories2 as $key => $name) {
                    $products_main_sub_categories2 = new ProductsMainSubCategories2();
                    $products_main_sub_categories2->products_id = $product->products_id;
                    $products_main_sub_categories2->main_sub_categories2_id = $name;
                    $products_main_sub_categories2->save();
                }
            }

            if ($product_main_sub_categories3) {
                $products_main_sub_categories3 = ProductsMainSubCategories3::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories3 as $key => $name) {
                    $products_main_sub_categories3 = new ProductsMainSubCategories3();
                    $products_main_sub_categories3->products_id = $product->products_id;
                    $products_main_sub_categories3->main_sub_categories3_id = $name;
                    $products_main_sub_categories3->save();
                }
            }

            if ($product_main_sub_categories4) {
                $products_main_sub_categories4 = ProductsMainSubCategories4::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories4 as $key => $name) {
                    $products_main_sub_categories4 = new ProductsMainSubCategories4();
                    $products_main_sub_categories4->products_id = $product->products_id;
                    $products_main_sub_categories4->main_sub_categories4_id = $name;
                    $products_main_sub_categories4->save();
                }
            }

            if ($product_main_sub_categories5) {
                $products_main_sub_categories5 = ProductsMainSubCategories5::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories5 as $key => $name) {
                    $products_main_sub_categories5 = new ProductsMainSubCategories5();
                    $products_main_sub_categories5->products_id = $product->products_id;
                    $products_main_sub_categories5->main_sub_categories5_id = $name;
                    $products_main_sub_categories5->save();
                }
            }

            if ($request->hasFile('coverimg')) {
                foreach ($coverimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/coverimg', 'public');
                        $imagePath = str_replace('img/coverimg/', '/storage/img/coverimg/', $imagePath);
                        $products_desciptionimg = new ProductCoverImg();
                        $products_desciptionimg->products_id = $product->products_id;
                        $products_desciptionimg->url_img = $imagePath;
                        $products_desciptionimg->save();
                    }
                }
            }


            if ($request->hasFile('desciptionimg')) {
                foreach ($desciptionimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/desciptionimg', 'public');
                        $imagePath = str_replace('img/desciptionimg/', '/storage/img/desciptionimg/', $imagePath);
                        $products_desciptionimg = new ProductsDesciptionimg();
                        $products_desciptionimg->products_id = $product->products_id;
                        $products_desciptionimg->url_img = $imagePath;
                        $products_desciptionimg->save();
                    }
                }
            }

            if ($request->hasFile('highlightimg')) {
                foreach ($highlightimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/highlightimg', 'public');
                        $imagePath = str_replace('img/highlightimg/', '/storage/img/highlightimg/', $imagePath);
                        $products_highlightimg = new ProductsHighlightimg();
                        $products_highlightimg->products_id = $product->products_id;
                        $products_highlightimg->url_img = $imagePath;
                        $products_highlightimg->save();
                    }
                }
            }

            if ($request->hasFile('about_us')) {
                foreach ($about_us as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/aboutusimg', 'public');
                        $imagePath = str_replace('img/aboutusimg/', '/storage/img/aboutusimg/', $imagePath);
                        $products_about_us = new ProductsAboutus();
                        $products_about_us->products_id = $product->products_id;
                        $products_about_us->url_img = $imagePath;
                        $products_about_us->save();
                    }
                }
            }

            if ($request->hasFile('special_offer')) {
                foreach ($special_offer as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/Specialofferimg', 'public');
                        $imagePath = str_replace('img/Specialofferimg/', '/storage/img/Specialofferimg/', $imagePath);
                        $products_special_offer = new ProductsSpecialOffer();
                        $products_special_offer->products_id = $product->products_id;
                        $products_special_offer->url_img = $imagePath;
                        $products_special_offer->save();
                    }
                }
            }

            if ($request->hasFile('voucher_note')) {
                foreach ($voucher_note as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/Vouchernoteimg', 'public');
                        $imagePath = str_replace('img/Vouchernoteimg/', '/storage/img/Vouchernoteimg/', $imagePath);
                        $products_voucher_note = new ProductsVoucherNote();
                        $products_voucher_note->products_id = $product->products_id;
                        $products_voucher_note->url_img = $imagePath;
                        $products_voucher_note->save();
                    }
                }
            }

            if ($request->hasFile('contact')) {
                foreach ($contact as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/contactimg', 'public');
                        $imagePath = str_replace('img/contactimg/', '/storage/img/contactimg/', $imagePath);
                        $products_contact = new ProductsContact();
                        $products_contact->products_id = $product->products_id;
                        $products_contact->url_img = $imagePath;
                        $products_contact->save();
                    }
                }
            }

            $jtr = JTR::where('product_no', $id_api)->get();
            $update = JTR::find($jtr[0]->jtr_id);
            $update->status_addproduct = 1;
            $update->save();

            return response()->json(['message' => 'Form submitted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }

    public function post_updatelengthpricejtr(Request $request)
    {
        $products_id = $request->products_id;
        $length_price = $request->length_price;
        $dateArray = json_decode($request->input('dateArray'), true);

        foreach ($dateArray as $date) {
            $update = Products_Plans::where('products_id', $products_id)->where('day', $date)->first();

            if ($update) {
                // อัพเดตราคาหากพบข้อมูลอยู่แล้ว
                $update->price = $length_price;
                $update->updated_at = now();
                $update->save();
            }
        }

        return response()->json(['message' => 'อัพเดตข้อมูลสำเร็จ'], 200);
    }

    public function dashboardAiralo(Request $request)
    {
        $search = $request->search;
        // dd($search);
        $search2 = $request->search2;
        $data = AiraloType::join('arl_operators', 'arl_product_type.id', '=', 'arl_operators.arl_product_type_id')
            ->select('arl_operators.id', 'arl_operators.title', 'arl_product_type.slug')
            ->where('arl_operators.status', '=', 0);

        $country = $data->pluck('slug')->unique();
        // dd($data);
        if ($search != null) {
            $data->where('arl_operators.title', 'like', '%' . $search . '%');
        }
        if ($search2 != null) {
            $data->where('arl_product_type.slug', '=', $search2);
        }

        $partner_id = Partner::where('name', 'AIRALO')->value('partner_id');

        $count = $data->count();

        $data = $data->paginate(20);

        return view('product.airalo.dashboard', compact('search', 'search2', 'count', 'partner_id', 'data', 'country'));
    }
    public function addproductAiralo($id, Request $request)
    {
        $partner_id = $request->partner_id;
        $partner = Partner::find($partner_id);
        $product_type = ProductType::where('partner_id', $partner_id)->get();
        $product = AiraloOperators::where('id', $id)->get();
        $product_plan = AiraloOperators::join('arl_packages', 'arl_operators.id', '=', 'arl_packages.arl_operators_id')
            ->select('arl_operators.id','arl_packages.data', 'arl_packages.type', 'arl_packages.id as arl_plans_id', 'arl_packages.pk_id', 'arl_packages.price', 'arl_packages.title')
            ->where('arl_packages.arl_operators_id', '=', $id)
            ->get();
        $GlobalModel = new GlobalModel();

        // ดึงข้อมูล tags ที่เชื่อมโยงกับ products
        $products_tage = DB::table('products_tage')
            ->join('tags', 'tags.tags_id', '=', 'products_tage.tags_id')
            ->where('products_tage.products_id', $id)
            ->pluck('tags.name'); // ดึงชื่อ tag แทน

        $currency_uob = CurrencyUob::find(2);
        $groupproduct = GroupProduct::all();
        $type_form = FormProduct::all();

        $main_categories = MainCategories::all();
        $main_sub_categories1 = MainSubCategories1::all();
        $main_sub_categories2 = MainSubCategories2::all();
        $main_sub_categories3 = MainSubCategories3::all();
        $main_sub_categories4 = MainSubCategories4::all();

        return view('product.airalo.addproduct', compact('id', 'partner', 'product_type', 'product', 'product_plan', 'currency_uob', 'groupproduct', 'type_form', 'main_categories', 'main_sub_categories1', 'main_sub_categories2', 'main_sub_categories3', 'main_sub_categories4', 'products_tage'));
    }
    public function post_addproductAiralo(Request $request)
    {
        $userId = auth()->id();
        $validatedData = $request->validate([
            'tags' => 'nullable|string', // Tags จะถูกส่งเป็น JSON string
            'product_name' => 'required|unique:products,product_name',  // ยกเว้น ID ปัจจุบัน
        ], [
            'product_name.unique' => 'ชื่อสินค้านี้มีอยู่ในระบบแล้ว',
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
            $productType = $request->productType;
            $product_type_id = $request->product_type_name;
            $type_form = $request->type_form;
            $promotion_start_date = $request->promotion_start_date;
            $promotion_start_time = $request->promotion_start_time;
            $promotion_end_date = $request->promotion_end_date;
            $promotion_end_time = $request->promotion_end_time;
            $desciption_name = $request->desciption_text;
            $highlight_name = $request->highlight_text;
            $about_us_name = $request->about_us_text;
            $special_offer_name = $request->special_offer_text;
            $voucher_note_name = $request->voucher_note_text;
            $contact_name = $request->contact_text;
            $product_return_name = $request->product_return_name;
            $product_return_policy_name = $request->product_return_policy_name;
            $coverimg = $request->file('coverimg');
            $desciptionimg = $request->file('desciptionimg');
            $highlightimg = $request->file('highlightimg');
            $about_us = $request->file('about_us');
            $special_offer = $request->file('special_offer');
            $voucher_note = $request->file('voucher_note');
            $contact = $request->file('contact');
            $plans = json_decode($request->input('plans'), true);

            $group_product = $request->input('group_product', []);
            $product_main_sub_categories1 = $request->input('product_main_sub_categories1', []);
            $product_main_sub_categories2 = $request->input('product_main_sub_categories2', []);
            $product_main_sub_categories3 = $request->input('product_main_sub_categories3', []);
            $product_main_sub_categories4 = $request->input('product_main_sub_categories4', []);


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
            $product->highlight_name = $highlight_name;
            $product->about_us_name = $about_us_name;
            $product->special_offer_name = $special_offer_name;
            $product->voucher_note_name = $voucher_note_name;
            $product->contact_name = $contact_name;
            $product->product_return_name =  $product_return_name;
            $product->product_return_policy_name =  $product_return_policy_name;
            $product->status = 1;
            $product->user_id_created =  $userId;
            $product->source =  "airalo";

            if ($promotion_start_date != null && $promotion_start_time != null && $promotion_end_date != null && $promotion_end_time != null) {
                $product->promotion_state = 1;
            }
            if ($plans[0]['plans_type_ad'] == 'local') {
                $codeType = 'LC';
            } else {
                $codeType = 'GB';
            }
            $product_type = ProductType::find($product_type_id);
            $code = $codeType . $product_type->short_type;
            $code_products = $GlobalModel->get_code_products($code);
            $product->code_products = $code_products;

            $product->save();

            $products_id = $product->products_id;

            if ($request->tags) {
                // แปลง tags เป็น array
                $tags = json_decode($request->tags, true);

                foreach ($tags as $tag) {
                    // ตรวจสอบว่ามี tag อยู่ในตาราง tags หรือไม่ ถ้าไม่มีให้สร้างใหม่
                    $existingTag = Tags::firstOrCreate(['name' => $tag]);

                    // เพิ่ม tag เข้าไปใน products_tage
                    $products_tage = new ProductsTage();
                    $products_tage->products_id = $products_id;  // ใช้ $products_id ที่ถูกต้อง
                    $products_tage->tags_id = $existingTag->tags_id;  // ใส่ tags_id ที่ได้จากการสร้างหรือหา tag
                    $products_tage->save();
                }
            }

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
                    // Example assuming you have a Plan model
                    $newPlan = new Products_Plans();
                    $newPlan->products_id = $product->products_id;
                    $newPlan->day = $plan['plans'];
                    $newPlan->airalo_plans_id = $plan['arl_plans_id'];
                    $newPlan->airalo_plans_id = $plan['arl_plans_id'];
                    $newPlan->name = $plan['plans_type_ad'];

                    // Check if category column exists before trying to save
                    if (Schema::hasColumn('products_plans', 'category')) {
                        $newPlan->category = $plan['category'];
                    }

                    $newPlan->initial_price = $plan['initial_price_ad'];
                    $newPlan->usd_price = $plan['usd_price'];
                    $newPlan->price = $plan['price_ad'];
                    $newPlan->flash_sale_price = $plan['flash_sale_price_ad'];
                    $newPlan->save();
                }
            }

            if ($group_product) {
                foreach ($group_product as $key => $name) {
                    $main_categories = MainCategories::find($name);

                    if ($main_categories) {
                        $products_main_categories = new ProductsMainCategories();
                        $products_main_categories->products_id = $product->products_id;
                        $products_main_categories->main_categories_id = $name;
                        $products_main_categories->save();
                    }
                }
            }

            if ($product_main_sub_categories1) {
                $products_main_sub_categories1 = ProductsMainSubCategories1::where('products_id', $product->products_id)->delete();
                foreach ($group_product as $key => $name) {
                    $products_main_sub_categories1 = new ProductsMainSubCategories1();
                    $products_main_sub_categories1->products_id = $product->products_id;
                    $products_main_sub_categories1->main_sub_categories1_id = $name;
                    $products_main_sub_categories1->save();
                }
            }

            if ($product_main_sub_categories2) {
                $products_main_sub_categories2 = ProductsMainSubCategories2::where('products_id', $product->products_id)->delete();
                foreach ($group_product as $key => $name) {
                    $products_main_sub_categories2 = new ProductsMainSubCategories2();
                    $products_main_sub_categories2->products_id = $product->products_id;
                    $products_main_sub_categories2->main_sub_categories2_id = $name;
                    $products_main_sub_categories2->save();
                }
            }

            if ($product_main_sub_categories3) {
                $products_main_sub_categories3 = ProductsMainSubCategories3::where('products_id', $product->products_id)->delete();
                foreach ($group_product as $key => $name) {
                    $products_main_sub_categories3 = new ProductsMainSubCategories3();
                    $products_main_sub_categories3->products_id = $product->products_id;
                    $products_main_sub_categories3->main_sub_categories3_id = $name;
                    $products_main_sub_categories3->save();
                }
            }

            if ($product_main_sub_categories4) {
                $products_main_sub_categories4 = ProductsMainSubCategories4::where('products_id', $product->products_id)->delete();
                foreach ($group_product as $key => $name) {
                    $products_main_sub_categories4 = new ProductsMainSubCategories4();
                    $products_main_sub_categories4->products_id = $product->products_id;
                    $products_main_sub_categories4->main_sub_categories4_id = $name;
                    $products_main_sub_categories4->save();
                }
            }

            if ($request->hasFile('coverimg')) {
                foreach ($coverimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/coverimg', 'public');
                        $imagePath = str_replace('img/coverimg/', '/storage/img/coverimg/', $imagePath);
                        $products_desciptionimg = new ProductCoverImg();
                        $products_desciptionimg->products_id = $product->products_id;
                        $products_desciptionimg->url_img = $imagePath;
                        $products_desciptionimg->save();
                    }
                }
            }

            if ($request->hasFile('desciptionimg')) {
                foreach ($desciptionimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/desciptionimg', 'public');
                        $imagePath = str_replace('img/desciptionimg/', '/storage/img/desciptionimg/', $imagePath);
                        $products_desciptionimg = new ProductsDesciptionimg();
                        $products_desciptionimg->products_id = $product->products_id;
                        $products_desciptionimg->url_img = $imagePath;
                        $products_desciptionimg->save();
                    }
                }
            }

            if ($request->hasFile('highlightimg')) {
                foreach ($highlightimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/highlightimg', 'public');
                        $imagePath = str_replace('img/highlightimg/', '/storage/img/highlightimg/', $imagePath);
                        $products_highlightimg = new ProductsHighlightimg();
                        $products_highlightimg->products_id = $product->products_id;
                        $products_highlightimg->url_img = $imagePath;
                        $products_highlightimg->save();
                    }
                }
            }

            if ($request->hasFile('about_us')) {
                foreach ($about_us as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/aboutusimg', 'public');
                        $imagePath = str_replace('img/aboutusimg/', '/storage/img/aboutusimg/', $imagePath);
                        $products_about_us = new ProductsAboutus();
                        $products_about_us->products_id = $product->products_id;
                        $products_about_us->url_img = $imagePath;
                        $products_about_us->save();
                    }
                }
            }

            if ($request->hasFile('special_offer')) {
                foreach ($special_offer as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/Specialofferimg', 'public');
                        $imagePath = str_replace('img/Specialofferimg/', '/storage/img/Specialofferimg/', $imagePath);
                        $products_special_offer = new ProductsSpecialOffer();
                        $products_special_offer->products_id = $product->products_id;
                        $products_special_offer->url_img = $imagePath;
                        $products_special_offer->save();
                    }
                }
            }

            if ($request->hasFile('voucher_note')) {
                foreach ($voucher_note as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/Vouchernoteimg', 'public');
                        $imagePath = str_replace('img/Vouchernoteimg/', '/storage/img/Vouchernoteimg/', $imagePath);
                        $products_voucher_note = new ProductsVoucherNote();
                        $products_voucher_note->products_id = $product->products_id;
                        $products_voucher_note->url_img = $imagePath;
                        $products_voucher_note->save();
                    }
                }
            }

            if ($request->hasFile('contact')) {
                foreach ($contact as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/contactimg', 'public');
                        $imagePath = str_replace('img/contactimg/', '/storage/img/contactimg/', $imagePath);
                        $products_contact = new ProductsContact();
                        $products_contact->products_id = $product->products_id;
                        $products_contact->url_img = $imagePath;
                        $products_contact->save();
                    }
                }
            }
            // Update ------------------------------
            $operaters = AiraloOperators::where('id', $id_api)->first();

            // ตรวจสอบว่าพบรายการใน AiraloType หรือไม่
            if ($operaters) {
                // อัปเดตฟิลด์ status
                $operaters->status = 1;
                $operaters->save();
            }
            return response()->json(['message' => 'Form submitted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }
    public function dashboardVacay(Request $request)
    {
        $search = $request->search;
        $search2 = $request->search2;
        $data = VacayPackages::where('status', '=', 0);
        $country = $data->pluck('supported_countries')->unique();

        if ($search != null) {
            $data->where('name', 'like', '%' . $search . '%');
        }
        if ($search2 != null) {
            $data->where('supported_countries', '=', $search2);
        }

        $partner_id = Partner::where('name', 'VACAY')->value('partner_id');

        $count = $data->count();

        $data = $data->paginate(20);

        return view('product.vacay.dashboard', compact('search', 'search2', 'count', 'partner_id', 'data', 'country'));
    }
    public function addproductVacay($id, Request $request)
    {

        // dd($id);
        $partner_id = $request->partner_id;
        $partner = Partner::find($partner_id);
        $product_type = ProductType::where('partner_id', $partner_id)->get();
        $product = VacayPackages::where('id', '=', $id)->get();
        $product_plan = VacayPackages::where('id', '=', $id)->get();
        $countries = explode(',', $product[0]->supported_countries);
        $GlobalModel = new GlobalModel();

        // ดึงข้อมูล tags ที่เชื่อมโยงกับ products
        $products_tage = DB::table('products_tage')
            ->join('tags', 'tags.tags_id', '=', 'products_tage.tags_id')
            ->where('products_tage.products_id', $id)
            ->pluck('tags.name'); // ดึงชื่อ tag แทน

        $currency_uob = CurrencyUob::find(2);
        $groupproduct = GroupProduct::all();
        $type_form = FormProduct::all();

        $region = VacayRegion::get();
        $main_categories = MainCategories::all();
        $main_sub_categories1 = MainSubCategories1::all();
        $main_sub_categories2 = MainSubCategories2::all();
        $main_sub_categories3 = MainSubCategories3::all();
        $main_sub_categories4 = MainSubCategories4::all();


        return view('product.vacay.addproduct', compact('id', 'countries', 'partner', 'region', 'product_type', 'product', 'product_plan', 'currency_uob', 'groupproduct', 'type_form', 'main_categories', 'main_sub_categories1', 'main_sub_categories2', 'main_sub_categories3', 'main_sub_categories4', 'products_tage'));
    }
    public function createproductVacay(Request $request)
    {
        $countries = ArlCoverages::all();
        return view('product.vacay.createproduct', compact('countries'));
    }
    public function post_createproductVacay(Request $request)
    {
        $validatedData = $request->validate([
            'product_name' => 'required|string|max:255|unique:vc_packages,name',
            'interface_name' => 'required|string|max:255|unique:vc_packages,pk_id',
        ]);
        try {
            \DB::beginTransaction();
            // สร้างข้อมูลของ VacayPackages
            $vc_packages = VacayPackages::create([
                'pk_id' => $request->interface_name,
                'name' => $request->product_name,
                'price' => $request->price,
                'discount' => $request->discount,
                'wholesale_price' => $request->wholesale_price,
                'data_details' => $request->data_details,
                'resource' => $request->resource,
                'brand' => $request->brand,
                'type' => $request->type,
                'system' => $request->system,
                'totalGB' => $request->totalGB,
                'validity_date' => $request->validity_date,
                'usage_days_count' => $request->usage_days_count,
                'cut_off_time' => $request->cut_off_time,
                'apn' => $request->apn,
                'activate_within' => $request->activate_within,
                'check_usage' => $request->check_usage,
                'remark' => $request->remark,
                '4G_5G' => $request->generation,
                'supported_countries' => $request->supported_countries,
                'supported_countries' => $request->supported_countries,
                'region' => $request->region,
                'network' => $request->network,
            ]);
            \DB::commit();
            return response()->json(['success' => true, 'message' => 'Successfully added product Vacay Packages']);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error($e->getMessage());
            return response()->json(['success' => false, 'message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }
    public function editcreateproductVacay($id, Request $request)
    {
        $product = VacayPackages::where('id', '=', $id)->get();
        return view('product.vacay.editcreateproduct', compact('id', 'product'));
    }
    public function post_edit_createproductVacay(Request $request)
    {
        try {
            $id = $request->input('id');
            $interface_name = $request->input('interface_name');
            $product_name = $request->input('product_name');
            $data_details = $request->input('data_details');
            $resource = $request->input('resource');
            $brand = $request->input('brand');
            $type = $request->input('type');
            $system = $request->input('system');
            $totalGB = $request->input('totalGB');
            $validity_date = $request->input('validity_date');
            $usage_days_count = $request->input('usage_days_count');
            $cut_off_time = $request->input('cut_off_time');
            $apn = $request->input('apn');
            $activate_within = $request->input('activate_within');
            $check_usage = $request->input('check_usage');
            $remark = $request->input('remark');
            $generation = $request->input('generation');
            $supported_countries = $request->input('supported_countries');
            $region = $request->input('region');
            $network = $request->input('network');
            $discount = $request->input('discount');
            $price = $request->input('price');
            $wholesale_price = $request->input('wholesale_price');

            $vacay = VacayPackages::find($id);
            $vacay->pk_id = $interface_name;
            $vacay->name = $product_name;
            $vacay->data_details = $data_details;
            $vacay->resource = $resource;
            $vacay->brand = $brand;
            $vacay->type = $type;
            $vacay->system = $system;
            $vacay->totalGB = $totalGB;
            $vacay->validity_date = $validity_date;
            $vacay->usage_days_count = $usage_days_count;
            $vacay->cut_off_time = $cut_off_time;
            $vacay->apn = $apn;
            $vacay->activate_within = $activate_within;
            $vacay->check_usage = $check_usage;
            $vacay->remark = $remark;
            $vacay['4G_5G'] = $generation;
            $vacay->supported_countries = $supported_countries;
            $vacay->region = $region;
            $vacay->network = $network;
            $vacay->discount = $discount;
            $vacay->price = $price;
            $vacay->wholesale_price = $wholesale_price;
            $vacay->save();

            return response()->json(['message' => 'Form submitted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }
    public function delete_createproductVacay($id, Request $request)
    {
        try {
            $vacay = VacayPackages::find($id);
            $vacay->delete();
            return response()->json(['message' => 'Form submitted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }
    public function post_addproductVacay(Request $request)
    {
        $userId = auth()->id();
        $products_id = $request->products_id;
        $validatedData = $request->validate([
            'tags' => 'nullable|string', // Tags จะถูกส่งเป็น JSON string
            'product_name' => 'required|unique:products,product_name,' . $products_id . ',products_id',  // ยกเว้น ID ปัจจุบัน
        ], [
            'product_name.unique' => 'ชื่อสินค้านี้มีอยู่ในระบบแล้ว',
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
            $productType = $request->productType;
            $region = $request->region;
            $product_type_id = $request->product_type_name;
            $type_form = $request->type_form;
            $promotion_start_date = $request->promotion_start_date;
            $promotion_start_time = $request->promotion_start_time;
            $promotion_end_date = $request->promotion_end_date;
            $promotion_end_time = $request->promotion_end_time;
            $desciption_name = $request->desciption_text;
            $highlight_name = $request->highlight_text;
            $about_us_name = $request->about_us_text;
            $special_offer_name = $request->special_offer_text;
            $voucher_note_name = $request->voucher_note_text;
            $contact_name = $request->contact_text;
            $product_return_name = $request->product_return_name;
            $product_return_policy_name = $request->product_return_policy_name;
            $coverimg = $request->file('coverimg');
            $desciptionimg = $request->file('desciptionimg');
            $highlightimg = $request->file('highlightimg');
            $about_us = $request->file('about_us');
            $special_offer = $request->file('special_offer');
            $voucher_note = $request->file('voucher_note');
            $contact = $request->file('contact');
            $plans = json_decode($request->input('plans'), true);

            $group_product = $request->input('group_product', []);
            $product_main_sub_categories1 = $request->input('product_main_sub_categories1', []);
            $product_main_sub_categories2 = $request->input('product_main_sub_categories2', []);
            $product_main_sub_categories3 = $request->input('product_main_sub_categories3', []);
            $product_main_sub_categories4 = $request->input('product_main_sub_categories4', []);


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
            $product->highlight_name = $highlight_name;
            $product->about_us_name = $about_us_name;
            $product->special_offer_name = $special_offer_name;
            $product->voucher_note_name = $voucher_note_name;
            $product->contact_name = $contact_name;
            $product->product_return_name =  $product_return_name;
            $product->product_return_policy_name =  $product_return_policy_name;
            $product->status = 1;
            $product->status_vat = 1;
            $product->user_id_created =  $userId;
            $product->source =  "vacay";

            if ($promotion_start_date != null && $promotion_start_time != null && $promotion_end_date != null && $promotion_end_time != null) {
                $product->promotion_state = 1;
            }
            $codeType = 'VC';
            $product_type = ProductType::find($product_type_id);
            $code = $codeType . $product_type->short_type;
            $code_products = $GlobalModel->get_code_products($code);
            $product->code_products = $code_products;

            $product->save();

            $products_id = $product->products_id;

            if ($request->tags) {
                // แปลง tags เป็น array
                $tags = json_decode($request->tags, true);

                foreach ($tags as $tag) {
                    // ตรวจสอบว่ามี tag อยู่ในตาราง tags หรือไม่ ถ้าไม่มีให้สร้างใหม่
                    $existingTag = Tags::firstOrCreate(['name' => $tag]);

                    // เพิ่ม tag เข้าไปใน products_tage
                    $products_tage = new ProductsTage();
                    $products_tage->products_id = $products_id;  // ใช้ $products_id ที่ถูกต้อง
                    $products_tage->tags_id = $existingTag->tags_id;  // ใส่ tags_id ที่ได้จากการสร้างหรือหา tag
                    $products_tage->save();
                }
            }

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
                    // Example assuming you have a Plan model
                    $newPlan = new Products_Plans();
                    $newPlan->products_id = $product->products_id;
                    $newPlan->day = $plan['plans'];
                    $newPlan->vacay_plans_id = $plan['vacay_plans_id'];
                    $newPlan->name = $plan['plans_type_ad'];

                    // Check if category column exists before trying to save
                    if (Schema::hasColumn('products_plans', 'category')) {
                        $newPlan->category = $plan['category'];
                    }

                    $newPlan->initial_price = $plan['initial_price_ad'];
                    // $newPlan->usd_price = $plan['usd_price'];
                    $newPlan->price = $plan['price_ad'];
                    $newPlan->flash_sale_price = $plan['flash_sale_price_ad'];
                    $newPlan->save();
                }
            }

            if ($group_product) {
                foreach ($group_product as $key => $name) {
                    $main_categories = MainCategories::find($name);

                    if ($main_categories) {
                        $products_main_categories = new ProductsMainCategories();
                        $products_main_categories->products_id = $product->products_id;
                        $products_main_categories->main_categories_id = $name;
                        $products_main_categories->save();
                    }
                }
            }

            if ($product_main_sub_categories1) {
                $products_main_sub_categories1 = ProductsMainSubCategories1::where('products_id', $product->products_id)->delete();
                foreach ($group_product as $key => $name) {
                    $products_main_sub_categories1 = new ProductsMainSubCategories1();
                    $products_main_sub_categories1->products_id = $product->products_id;
                    $products_main_sub_categories1->main_sub_categories1_id = $name;
                    $products_main_sub_categories1->save();
                }
            }

            if ($product_main_sub_categories2) {
                $products_main_sub_categories2 = ProductsMainSubCategories2::where('products_id', $product->products_id)->delete();
                foreach ($group_product as $key => $name) {
                    $products_main_sub_categories2 = new ProductsMainSubCategories2();
                    $products_main_sub_categories2->products_id = $product->products_id;
                    $products_main_sub_categories2->main_sub_categories2_id = $name;
                    $products_main_sub_categories2->save();
                }
            }

            if ($product_main_sub_categories3) {
                $products_main_sub_categories3 = ProductsMainSubCategories3::where('products_id', $product->products_id)->delete();
                foreach ($group_product as $key => $name) {
                    $products_main_sub_categories3 = new ProductsMainSubCategories3();
                    $products_main_sub_categories3->products_id = $product->products_id;
                    $products_main_sub_categories3->main_sub_categories3_id = $name;
                    $products_main_sub_categories3->save();
                }
            }

            if ($product_main_sub_categories4) {
                $products_main_sub_categories4 = ProductsMainSubCategories4::where('products_id', $product->products_id)->delete();
                foreach ($group_product as $key => $name) {
                    $products_main_sub_categories4 = new ProductsMainSubCategories4();
                    $products_main_sub_categories4->products_id = $product->products_id;
                    $products_main_sub_categories4->main_sub_categories4_id = $name;
                    $products_main_sub_categories4->save();
                }
            }

            if ($request->hasFile('coverimg')) {
                foreach ($coverimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/coverimg', 'public');
                        $imagePath = str_replace('img/coverimg/', '/storage/img/coverimg/', $imagePath);
                        $products_desciptionimg = new ProductCoverImg();
                        $products_desciptionimg->products_id = $product->products_id;
                        $products_desciptionimg->url_img = $imagePath;
                        $products_desciptionimg->save();
                    }
                }
            }

            if ($request->hasFile('desciptionimg')) {
                foreach ($desciptionimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/desciptionimg', 'public');
                        $imagePath = str_replace('img/desciptionimg/', '/storage/img/desciptionimg/', $imagePath);
                        $products_desciptionimg = new ProductsDesciptionimg();
                        $products_desciptionimg->products_id = $product->products_id;
                        $products_desciptionimg->url_img = $imagePath;
                        $products_desciptionimg->save();
                    }
                }
            }

            if ($request->hasFile('highlightimg')) {
                foreach ($highlightimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/highlightimg', 'public');
                        $imagePath = str_replace('img/highlightimg/', '/storage/img/highlightimg/', $imagePath);
                        $products_highlightimg = new ProductsHighlightimg();
                        $products_highlightimg->products_id = $product->products_id;
                        $products_highlightimg->url_img = $imagePath;
                        $products_highlightimg->save();
                    }
                }
            }

            if ($request->hasFile('about_us')) {
                foreach ($about_us as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/aboutusimg', 'public');
                        $imagePath = str_replace('img/aboutusimg/', '/storage/img/aboutusimg/', $imagePath);
                        $products_about_us = new ProductsAboutus();
                        $products_about_us->products_id = $product->products_id;
                        $products_about_us->url_img = $imagePath;
                        $products_about_us->save();
                    }
                }
            }

            if ($request->hasFile('special_offer')) {
                foreach ($special_offer as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/Specialofferimg', 'public');
                        $imagePath = str_replace('img/Specialofferimg/', '/storage/img/Specialofferimg/', $imagePath);
                        $products_special_offer = new ProductsSpecialOffer();
                        $products_special_offer->products_id = $product->products_id;
                        $products_special_offer->url_img = $imagePath;
                        $products_special_offer->save();
                    }
                }
            }

            if ($request->hasFile('voucher_note')) {
                foreach ($voucher_note as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/Vouchernoteimg', 'public');
                        $imagePath = str_replace('img/Vouchernoteimg/', '/storage/img/Vouchernoteimg/', $imagePath);
                        $products_voucher_note = new ProductsVoucherNote();
                        $products_voucher_note->products_id = $product->products_id;
                        $products_voucher_note->url_img = $imagePath;
                        $products_voucher_note->save();
                    }
                }
            }

            if ($request->hasFile('contact')) {
                foreach ($contact as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/contactimg', 'public');
                        $imagePath = str_replace('img/contactimg/', '/storage/img/contactimg/', $imagePath);
                        $products_contact = new ProductsContact();
                        $products_contact->products_id = $product->products_id;
                        $products_contact->url_img = $imagePath;
                        $products_contact->save();
                    }
                }
            }
            // Update ------------------------------
            $packages = VacayPackages::where('id', $id_api)->first();
            $region = VacayRegion::where('name', $region)->first();

            // ตรวจสอบว่าพบรายการใน AiraloType หรือไม่
            if ($packages) {
                // อัปเดตฟิลด์ region
                if ($region) {
                    $packages->region = $region->id;
                }
                // อัปเดตฟิลด์ status
                $packages->status = 1;
                $packages->save();
            }
            return response()->json(['message' => 'Form submitted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }
    public function addgroupbyproduct(Request $request)
    {
        $products = Products::all(); // ดึงข้อมูลสินค้าทั้งหมดจากฐานข้อมูล
        $products_plans = Products::all(); // ดึงข้อมูลสินค้าทั้งหมดจากฐานข้อมูล
        $product_trip = Products::all();
        $products_tage = Products::all();
        return view('product.addgroupbyproduct', compact('products', 'products_plans', 'product_trip', 'products_tage'));
    }


    public function post_addgroupbyproduct(Request $request)
    {
        try {
            // แปลงข้อมูล products จาก JSON เป็น array หากส่งมาเป็น JSON
            $products = is_string($request->products) ? json_decode($request->products, true) : $request->products;

            // ตรวจสอบว่ามีสินค้าในคำขอหรือไม่
            if (empty($products) || !is_array($products)) {
                return response()->json(['message' => 'กรุณาเลือกสินค้าที่ต้องการอัพเดต'], 400);
            }

            // อัพเดตข้อมูลของสินค้าที่ตรงกับ ID ที่ส่งมา
            Products::whereIn('products_id', $products)->update([
                'desciption_name' => $request->desciption_text,
                'highlight_name' => $request->highlight_text,
                'about_us_name' => $request->about_us_text,
                'special_offer_name' => $request->special_offer_text,
                'voucher_note_name' => $request->voucher_note_text,
                'contact_name' => $request->contact_text,
                'product_return_name' => $request->product_return_name,
                'product_return_policy_name' => $request->product_return_policy_name,
            ]);

            // ส่งข้อความตอบกลับเมื่ออัพเดตสำเร็จ
            return response()->json(['message' => 'บันทึกข้อมูลสำเร็จ'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()], 500);
        }
    }
    public function products_group_price_dashboard(Request $request)
    {
        $products_group_price = ProductsGroupPrice::paginate(10);

        return view('product.products_group_price.dashboard', compact('products_group_price'));
    }

    public function products_group_price_list($id, Request $request)
    {
        $products_group_price_list = ProductsGroupPriceList::where('products_group_price_id', $id)->paginate(10);

        return view('product.products_group_price.list', compact('products_group_price_list', 'id'));
    }


    public function addGroupPackagePrice(Request $request)
    {

        $product_trip = Products::orderBy('product_name', 'asc')->get();
        $product_trip_other = Products::orderBy('product_name', 'asc')->get();
        $products_plans = Products_Plans::orderBy('products_id', 'asc')->get();
        $products = Products::all();
        $currency_uob = CurrencyUob::all();
        $main_categories = MainCategories::all();
        $main_sub_categories1 = MainSubCategories1::all();
        $main_sub_categories2 = MainSubCategories2::all();
        $main_sub_categories3 = MainSubCategories3::all();
        $main_sub_categories4 = MainSubCategories4::all();
        $main_sub_categories5 = MainSubCategories5::all();
        $products_main_categories = ProductsMainCategories::all();
        $product_type = ProductType::all();


        // dd($product_trip);
        return view('product.products_group_price.addGroupPackagePrice', compact('product_trip', 'product_trip_other', 'products_plans', 'products', 'currency_uob', 'main_categories', 'main_sub_categories1', 'main_sub_categories2', 'main_sub_categories3','main_sub_categories4', 'main_sub_categories5', 'products_main_categories', 'product_type'));
    }

    public function post_product_group_price_add(Request $request)
    {
        $validatedData = $request->validate([
            'product_group_price_name' => 'required|string|max:255|unique:products_group_price,product_group_price_name',
            'product_group_price' => 'required|numeric|min:0',
            'product_group_price_detail' => 'nullable|string',
            'products_plans' => 'required|string', // รับเป็น JSON string
        ]);

        try {
            \DB::beginTransaction();

            // สร้างข้อมูลของ ProductsGroupPrice
            $productsGroupPrice = ProductsGroupPrice::create([
                'product_group_price_name' => $request->product_group_price_name,
                'price' => $request->product_group_price,
                'detail' => $request->product_group_price_detail,
            ]);

            // แปลง JSON เป็น array
            $productsPlans = json_decode($request->products_plans, true);

            // วนลูปบันทึกข้อมูลแผนสินค้า
            foreach ($productsPlans as $products_plan) {
                ProductsGroupPriceList::create([
                    'products_group_price_id' => $productsGroupPrice->products_group_price_id,
                    'products_id' => $products_plan['products_id'],
                    'products_plans_id' => $products_plan['products_plans_id'],
                    'original_amount' => $products_plan['original_amount'],
                    'initial_price' => $products_plan['calculated_price'],
                    'discount' => $products_plan['discount'],
                    'calculated_price' => $products_plan['total_price'],
                ]);
            }

            \DB::commit();
            return response()->json(['success' => true, 'message' => 'Successfully added product group price']);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error($e->getMessage());
            return response()->json(['success' => false, 'message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function delete_product_group_price($id)
    {
        try {
            $products_group_price = productsGroupPrice::find($id);

            if (!$products_group_price) {
                return response()->json(['message' => __('Not_found')], 404);
            }

            $products_group_price->delete();

            return response()->json(['message' => __('Delete_successfully')], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
        }
    }

    public function main_product_type_dashboard(Request $request)
    {
        $product_type = productType::paginate(10);
        return view('product.main_product_type.dashboard', compact('product_type'));
    }

    public function main_product_type_add(Request $request)
    {
        $partner_id = $request->partner_id;
        $partner = Partner::all();
        $product_type = productType::all();
        return view('product.main_product_type.add', compact('product_type', 'partner'));
    }

    public function main_product_type_edit($id)
    {
        $product_type = ProductType::findOrFail($id);
        $partner = Partner::all();

        return view('product.main_product_type.edit', compact('product_type', 'partner'));
    }


    public function post_main_product_type_add(Request $request)
    {
        \DB::beginTransaction();

        try {
            // Validate the request data
            $request->validate([
                'partner_id' => 'required|string',
                'name_type' => 'required|string|max:255',
                'short_type' => 'required|string|max:50',
            ]);

            // สร้างข้อมูลใหม่ในตาราง productType
            $productType = new ProductType();
            $productType->partner_id = $request->partner_id;
            $productType->name_type = $request->name_type;
            $productType->short_type = $request->short_type;
            $productType->save();


            return response()->json(['success' => true, 'message' => 'Successfully added main product type']);
        } catch (\Exception $e) {

            return response()->json(['success' => false, 'message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function update_main_product_type(Request $request)
    {
        // Validate the request data
        $request->validate([
            'product_type_id' => 'required|exists:product_type,product_type_id', // Make sure the ID exists
            'partner_id' => 'required|string',
            'name_type' => 'required|string|max:255',
            'short_type' => 'required|string|max:50',
        ]);

        try {
            // Find the product type by ID
            $productType = ProductType::findOrFail($request->product_type_id);
            $productType->partner_id = $request->partner_id;
            $productType->name_type = $request->name_type;
            $productType->short_type = $request->short_type;
            $productType->save();

            return response()->json(['success' => true, 'message' => 'Successfully updated main product type']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function delete_main_product_type($id)
    {
        try {
            // ค้นหาประเภทสินค้าตาม ID และลบ
            $productType = ProductType::findOrFail($id);
            $productType->delete();

            return response()->json(['message' => 'ลบข้อมูลสำเร็จ'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'เกิดข้อผิดพลาดในการลบข้อมูล', 'error' => $e->getMessage()], 500);
        }
    }
    public function addproductcustomize()
    {
        $main_categories = MainCategories::all();
        $main_sub_categories1 = MainSubCategories1::all();
        $main_sub_categories2 = MainSubCategories2::all();
        $main_sub_categories3 = MainSubCategories3::all();
        $main_sub_categories4 = MainSubCategories4::all();
        $main_sub_categories5 = MainSubCategories5::all();

        $type_form = FormProduct::all();
        $product_type = ProductType::where('partner_id', 6)->get();

        $products_tage = DB::table('products_tage')
            ->join('tags', 'tags.tags_id', '=', 'products_tage.tags_id')
            ->pluck('tags.name');


        return view('product.customize.add', compact('main_categories', 'main_sub_categories1', 'main_sub_categories2', 'main_sub_categories3', 'main_sub_categories4', 'main_sub_categories5', 'type_form', 'product_type', 'products_tage'));
    }

    public function post_addproductcustomize(Request $request)
    {
        Log::info('request post_addproductcustomize', ['user_id' => $request->all()]);
        $userId = auth()->id();
        $validatedData = $request->validate([
            'tags' => 'nullable|string', // Tags จะถูกส่งเป็น JSON string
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
            $product_params = $slug;
            $product_type_id = $request->product_type_name;
            $type_form = $request->type_form;
            $promotion_start_date = $request->promotion_start_date;
            $promotion_start_time = $request->promotion_start_time;
            $promotion_end_date = $request->promotion_end_date;
            $promotion_end_time = $request->promotion_end_time;
            $desciption_name = $request->desciption_text;
            $highlight_name = $request->highlight_text;
            $about_us_name = $request->about_us_text;
            $special_offer_name = $request->special_offer_text;
            $voucher_note_name = $request->voucher_note_text;
            $contact_name = $request->contact_text;
            $product_return_name = $request->product_return_name;
            $product_return_policy_name = $request->product_return_policy_name;
            $product_return_name = $request->product_return_name;
            $product_return_policy_name = $request->product_return_policy_name;
            $promotion_type = $request->promotion_type;
            $coverimg = $request->file('coverimg');

            $desciptionimg = $request->file('desciptionimg');
            $highlightimg = $request->file('highlightimg');
            $about_us = $request->file('about_us');
            $special_offer = $request->file('special_offer');
            $voucher_note = $request->file('voucher_note');
            $contact = $request->file('contact');

            $selectArray = json_decode($request->selectArray, true);

            $json_data = json_decode($request->planArray, true);


            $group_product = $request->input('group_product', []);
            $product_main_sub_categories1 = $request->input('product_main_sub_categories1', []);
            $product_main_sub_categories2 = $request->input('product_main_sub_categories2', []);
            $product_main_sub_categories3 = $request->input('product_main_sub_categories3', []);
            $product_main_sub_categories4 = $request->input('product_main_sub_categories4', []);
            $product_main_sub_categories5 = $request->input('product_main_sub_categories5', []);




            $product = new Products();
            $product->product_name = $product_name;
            $product->product_params = $product_params;
            $product->product_type_id = $product_type_id;
            $product->type_form_linktivity = $type_form;
            $product->json_select = json_encode($selectArray); // Save JSON string

            $product->promotion_start_date = $promotion_start_date;
            $product->promotion_start_time = $promotion_start_time;
            $product->promotion_end_date = $promotion_end_date;
            $product->promotion_end_time = $promotion_end_time;
            $product->desciption_name = $desciption_name;
            $product->highlight_name = $highlight_name;
            $product->about_us_name = $about_us_name;
            $product->special_offer_name = $special_offer_name;
            $product->voucher_note_name = $voucher_note_name;
            $product->contact_name = $contact_name;
            $product->product_return_name = $product_return_name;
            $product->product_return_policy_name = $product_return_policy_name;
            $product->promotion_type = $promotion_type;

            $product->desciption_name_title = $request->input('desciption_name_title');
            $product->highlight_name_title = $request->input('highlight_name_title');
            $product->about_us_name_title = $request->input('about_us_name_title');
            $product->special_offer_name_title = $request->input('special_offer_name_title');
            $product->voucher_note_name_title = $request->input('voucher_note_name_title');
            $product->contact_name_title = $request->input('contact_name_title');
            $product->product_return_name_title = $request->input('product_return_name_title');
            $product->product_return_policy_name_title = $request->input('product_return_policy_name_title');

            // ตรวจสอบเงื่อนไขที่คุณต้องการ
            if (in_array($product_type_id, [15, 16])) {
                $product->status_vat = 1; // อัพเดต status_vat เป็น 1
            } else {
                $product->status_vat = 0; // หากเงื่อนไขไม่ตรงให้ตั้งค่าเป็น 0
            }
            $product->status = 1;
            $product->user_id_created = $userId;
            $product->source = "customize";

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

            if($json_data){
            foreach ($json_data as $key => $value) {

                $plan = new Products_Plans();
                $plan->products_id = $products_id;
                $plan->name = $json_data[$key]['name'];
                $plan->day = json_encode($value['list']);
                $plan->json_data = json_encode($value['list']);
                $plan->original_amount = $json_data[$key]['yen'];
                $plan->initial_price = $json_data[$key]['normal'];
                $plan->price = $json_data[$key]['promo'];
                $plan->flash_sale_price = $json_data[$key]['flashsale'];
                $plan->promotion_type = $json_data[$key]['promotion_type'];
                $plan->save();

                $code_products_plans = $GlobalModel->get_code_products_plans($code_products);
                    $list_products_plans = new ListProducts();
                    $list_products_plans->products_id = $product->products_id;
                    $list_products_plans->products_plans_id = $plan->products_plans_id;
                    $list_products_plans->name_product = $plan->name;
                    $list_products_plans->code_products = $code_products;
                    $list_products_plans->code_products_plans = $code_products_plans;
                    $list_products_plans->status = 1;
                    $list_products_plans->save();
                }
            }


            if ($request->tags) {
                // แปลง tags เป็น array
                $tags = json_decode($request->tags, true);

                foreach ($tags as $tag) {
                    // ตรวจสอบว่ามี tag อยู่ในตาราง tags หรือไม่ ถ้าไม่มีให้สร้างใหม่
                    $existingTag = Tags::firstOrCreate(['name' => $tag]);

                    // เพิ่ม tag เข้าไปใน products_tage
                    $products_tage = new ProductsTage();
                    $products_tage->products_id = $products_id;  // ใช้ $products_id ที่ถูกต้อง
                    $products_tage->tags_id = $existingTag->tags_id;  // ใส่ tags_id ที่ได้จากการสร้างหรือหา tag
                    $products_tage->save();
                }
            }




            if ($group_product) {
                foreach ($group_product as $key => $name) {
                    $main_categories = MainCategories::find($name);

                    if ($main_categories) {
                        $products_main_categories = new ProductsMainCategories();
                        $products_main_categories->products_id = $product->products_id;
                        $products_main_categories->main_categories_id = $name;
                        $products_main_categories->discount = $main_categories->discount;
                        $products_main_categories->save();
                    }
                }
            }

            if ($product_main_sub_categories1) {
                $products_main_sub_categories1 = ProductsMainSubCategories1::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories1 as $key => $name) {
                    $products_main_sub_categories1 = new ProductsMainSubCategories1();
                    $products_main_sub_categories1->products_id = $product->products_id;
                    $products_main_sub_categories1->main_sub_categories1_id = $name;
                    $products_main_sub_categories1->save();
                }
            }

            if ($product_main_sub_categories2) {
                $products_main_sub_categories2 = ProductsMainSubCategories2::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories2 as $key => $name) {
                    $products_main_sub_categories2 = new ProductsMainSubCategories2();
                    $products_main_sub_categories2->products_id = $product->products_id;
                    $products_main_sub_categories2->main_sub_categories2_id = $name;
                    $products_main_sub_categories2->save();
                }
            }

            if ($product_main_sub_categories3) {
                $products_main_sub_categories3 = ProductsMainSubCategories3::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories3 as $key => $name) {
                    $products_main_sub_categories3 = new ProductsMainSubCategories3();
                    $products_main_sub_categories3->products_id = $product->products_id;
                    $products_main_sub_categories3->main_sub_categories3_id = $name;
                    $products_main_sub_categories3->save();
                }
            }

            if ($product_main_sub_categories4) {
                $products_main_sub_categories4 = ProductsMainSubCategories4::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories4 as $key => $name) {
                    $products_main_sub_categories4 = new ProductsMainSubCategories4();
                    $products_main_sub_categories4->products_id = $product->products_id;
                    $products_main_sub_categories4->main_sub_categories4_id = $name;
                    $products_main_sub_categories4->save();
                }
            }

            if ($product_main_sub_categories5) {
                $products_main_sub_categories5 = ProductsMainSubCategories5::where('products_id', $product->products_id)->delete();
                foreach ($product_main_sub_categories5 as $key => $name) {
                    $products_main_sub_categories5 = new ProductsMainSubCategories5();
                    $products_main_sub_categories5->products_id = $product->products_id;
                    $products_main_sub_categories5->main_sub_categories5_id = $name;
                    $products_main_sub_categories5->save();
                }
            }

            if ($request->hasFile('coverimg')) {
                foreach ($coverimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/coverimg', 'public');
                        $imagePath = str_replace('img/coverimg/', '/storage/img/coverimg/', $imagePath);
                        $products_desciptionimg = new ProductCoverImg();
                        $products_desciptionimg->products_id = $product->products_id;
                        $products_desciptionimg->url_img = $imagePath;
                        $products_desciptionimg->save();
                    }
                }
            }

            if ($request->hasFile('desciptionimg')) {
                foreach ($desciptionimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/desciptionimg', 'public');
                        $imagePath = str_replace('img/desciptionimg/', '/storage/img/desciptionimg/', $imagePath);
                        $products_desciptionimg = new ProductsDesciptionimg();
                        $products_desciptionimg->products_id = $product->products_id;
                        $products_desciptionimg->url_img = $imagePath;
                        $products_desciptionimg->save();
                    }
                }
            }

            if ($request->hasFile('highlightimg')) {
                foreach ($highlightimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/highlightimg', 'public');
                        $imagePath = str_replace('img/highlightimg/', '/storage/img/highlightimg/', $imagePath);
                        $products_highlightimg = new ProductsHighlightimg();
                        $products_highlightimg->products_id = $product->products_id;
                        $products_highlightimg->url_img = $imagePath;
                        $products_highlightimg->save();
                    }
                }
            }

            if ($request->hasFile('about_us')) {
                foreach ($about_us as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/aboutusimg', 'public');
                        $imagePath = str_replace('img/aboutusimg/', '/storage/img/aboutusimg/', $imagePath);
                        $products_about_us = new ProductsAboutus();
                        $products_about_us->products_id = $product->products_id;
                        $products_about_us->url_img = $imagePath;
                        $products_about_us->save();
                    }
                }
            }

            if ($request->hasFile('special_offer')) {
                foreach ($special_offer as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/Specialofferimg', 'public');
                        $imagePath = str_replace('img/Specialofferimg/', '/storage/img/Specialofferimg/', $imagePath);
                        $products_special_offer = new ProductsSpecialOffer();
                        $products_special_offer->products_id = $product->products_id;
                        $products_special_offer->url_img = $imagePath;
                        $products_special_offer->save();
                    }
                }
            }

            if ($request->hasFile('voucher_note')) {
                foreach ($voucher_note as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/Vouchernoteimg', 'public');
                        $imagePath = str_replace('img/Vouchernoteimg/', '/storage/img/Vouchernoteimg/', $imagePath);
                        $products_voucher_note = new ProductsVoucherNote();
                        $products_voucher_note->products_id = $product->products_id;
                        $products_voucher_note->url_img = $imagePath;
                        $products_voucher_note->save();
                    }
                }
            }

            if ($request->hasFile('contact')) {
                foreach ($contact as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/contactimg', 'public');
                        $imagePath = str_replace('img/contactimg/', '/storage/img/contactimg/', $imagePath);
                        $products_contact = new ProductsContact();
                        $products_contact->products_id = $product->products_id;
                        $products_contact->url_img = $imagePath;
                        $products_contact->save();
                    }
                }
            }

            return response()->json(['message' => 'Form submitted successfully']);
        } catch (\Exception $e) {

            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }

    public function products_group_combo_dashboard(Request $request)
    {
        $products = Products::where('source', 'comboJTR')->paginate(10);

        $user = Auth::user();

        return view('GroupCombo.dashboard', compact('products', 'user'));
    }
    public function products_group_combo_add(Request $request)
    {

        $product_trip = Products::whereNotIn('products_id', function ($query) {
            $query->select('products_id')
                ->from('products_group_combo_list');
        })
            ->orderBy('product_name', 'asc') // เรียงตามชื่อสินค้า A → Z
            ->get();

        $product_trip_other = Products::orderBy('product_name', 'asc')->get();
        $products_tage = Products::all();
        $products = Products::all();

        return view('GroupCombo.add', compact('product_trip', 'product_trip_other', 'products', 'products_tage'));
    }

    public function products_group_combo_edit($id)
    {
        $products = Products::findOrFail($id);
        $product_trip = Products::orderBy('product_name', 'asc')->get();
        $product_trip_other = Products::orderBy('product_name', 'asc')->get();

        // ดึงข้อมูลสินค้าและ tags ที่เกี่ยวข้อง
        $products_group_combo_list = ProductsGroupComboList::where('list_products_id', $id)->get();
        $product_cover_img = ProductCoverImg::where('products_id', $id)->get();

        // สร้าง existingProducts เพื่อส่งไปยัง view
        $existingProducts = [];
        foreach ($products_group_combo_list as $product) {
            $existingProducts[] = [
                'product_trip_id' => $product->products_id,
                'tags' => explode(' ', $product->tags)
            ];
        }

        // ส่งตัวแปรไปยัง view
        return view('GroupCombo.edit', compact(

            'products_group_combo_list',
            'product_cover_img',
            'products',
            'product_trip',
            'product_trip_other',
            'existingProducts'
        ));
    }
    public function post_products_group_combo_add(Request $request)
    {
        $userId = auth()->id();
        // ตรวจความถูกต้องของข้อมูล
        $request->validate([
            'product_name' => 'required|string|max:255',
            'detail' => 'required|string|max:255',
        ]);


        DB::beginTransaction(); // เริ่ม Transaction

        try {
            // ตรวจสอบ Tags ซ้ำในฟอร์ม
            $tagsFromForm = [];
            $productsData = []; // Initialize productsData here

            if ($request->has('products')) {
                $productsData = json_decode($request->products, true); // Decode products JSON data
            }

            // ส่งคำขอ HTTP เพื่อสร้าง slug
            $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
                'product_name' => $request->product_name,
            ]);

            if (!$response->successful()) {
                return response()->json([
                    'message' => 'Failed to generate slug',
                    'error' => $response->body(),
                ], 500);
            }

            $slug = $response->json()['product_params'] ?? null;
            if (!$slug) {
                return response()->json(['message' => 'Slug key not found in API response'], 500);
            }

            $product_params = $slug;

            $desciption_name = $request->desciption_text;
            $highlight_name = $request->highlight_text;
            $about_us_name = $request->about_us_text;
            $special_offer_name = $request->special_offer_text;
            $voucher_note_name = $request->voucher_note_text;
            $contact_name = $request->contact_text;
            $product_return_name = $request->product_return_name;
            $product_return_policy_name = $request->product_return_policy_name;
            $coverimg = $request->file('coverimg');
            $desciptionimg = $request->file('desciptionimg');
            $highlightimg = $request->file('highlightimg');
            $about_us = $request->file('about_us');
            $special_offer = $request->file('special_offer');
            $voucher_note = $request->file('voucher_note');
            $contact = $request->file('contact');

            // สร้างรายการใหม่ในตาราง ProductsGroupCombo
            $products = new Products();
            $products->product_name = $request->product_name;
            $products->detail = $request->detail;
            $products->product_params = $slug;
            $products->desciption_name = $desciption_name;
            $products->highlight_name = $highlight_name;
            $products->about_us_name = $about_us_name;
            $products->special_offer_name = $special_offer_name;
            $products->voucher_note_name = $voucher_note_name;
            $products->contact_name = $contact_name;
            $products->product_return_name = $product_return_name;
            $products->product_return_policy_name = $product_return_policy_name;
            $products->desciption_name_title = $request->input('desciption_name_title');
            $products->highlight_name_title = $request->input('highlight_name_title');
            $products->about_us_name_title = $request->input('about_us_name_title');
            $products->special_offer_name_title = $request->input('special_offer_name_title');
            $products->voucher_note_name_title = $request->input('voucher_note_name_title');
            $products->contact_name_title = $request->input('contact_name_title');
            $products->product_return_name_title = $request->input('product_return_name_title');
            $products->product_return_policy_name_title = $request->input('product_return_policy_name_title');
            $products->status = 1;
            $products->status_combo = 1;
            $products->user_id_created = $userId;
            $products->source = "comboJTR";

            $products->save();

            // บันทึกข้อมูล ProductsGroupComboList
            foreach ($productsData as $product) {
                $productTags = is_array($product['tags']) ? $product['tags'] : explode(',', $product['tags']);

                $pro = Products::find($product['product_trip_id']);

                $pro->product_params = $slug;

                $pro->save();

                $productsComboList = new ProductsGroupComboList();
                $productsComboList->list_products_id = $products->products_id;
                $productsComboList->products_id = $product['product_trip_id'];
                $productsComboList->tags = implode(
                    ',',
                    $productTags
                );
                $productsComboList->save();
            }

            // จัดการรูปภาพ descriptionimg
            if ($request->hasFile('desciptionimg')) {
                foreach ($request->file('desciptionimg') as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/desciptionimg', 'public');
                        $imagePath = str_replace('img/desciptionimg/', '/storage/img/desciptionimg/', $imagePath);

                        $productsDesciptionImg = new ProductsDesciptionImg();
                        $productsDesciptionImg->products_id = $products->products_id;
                        $productsDesciptionImg->url_img = $imagePath;
                        $productsDesciptionImg->save();
                    }
                }
            }

            if ($request->hasFile('coverimg')) {
                foreach ($coverimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/coverimg', 'public');
                        $imagePath = str_replace('img/coverimg/', '/storage/img/coverimg/', $imagePath);
                        $products_desciptionimg = new ProductCoverImg();
                        $products_desciptionimg->products_id = $products->products_id;
                        $products_desciptionimg->url_img = $imagePath;
                        $products_desciptionimg->save();
                    }
                }
            }

            if ($request->hasFile('highlightimg')) {
                foreach ($highlightimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/highlightimg', 'public');
                        $imagePath = str_replace('img/highlightimg/', '/storage/img/highlightimg/', $imagePath);
                        $products_highlightimg = new ProductsHighlightimg();
                        $products_highlightimg->products_id = $products->products_id;
                        $products_highlightimg->url_img = $imagePath;
                        $products_highlightimg->save();
                    }
                }
            }

            if ($request->hasFile('about_us')) {
                foreach ($about_us as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/aboutusimg', 'public');
                        $imagePath = str_replace('img/aboutusimg/', '/storage/img/aboutusimg/', $imagePath);
                        $products_about_us = new ProductsAboutus();
                        $products_about_us->products_id = $products->products_id;
                        $products_about_us->url_img = $imagePath;
                        $products_about_us->save();
                    }
                }
            }

            if ($request->hasFile('special_offer')) {
                foreach ($special_offer as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/Specialofferimg', 'public');
                        $imagePath = str_replace('img/Specialofferimg/', '/storage/img/Specialofferimg/', $imagePath);
                        $products_special_offer = new ProductsSpecialOffer();
                        $products_special_offer->products_id = $products->products_id;
                        $products_special_offer->url_img = $imagePath;
                        $products_special_offer->save();
                    }
                }
            }

            if ($request->hasFile('voucher_note')) {
                foreach ($voucher_note as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/Vouchernoteimg', 'public');
                        $imagePath = str_replace('img/Vouchernoteimg/', '/storage/img/Vouchernoteimg/', $imagePath);
                        $products_voucher_note = new ProductsVoucherNote();
                        $products_voucher_note->products_id = $products->products_id;
                        $products_voucher_note->url_img = $imagePath;
                        $products_voucher_note->save();
                    }
                }
            }

            if ($request->hasFile('contact')) {
                foreach ($contact as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/contactimg', 'public');
                        $imagePath = str_replace('img/contactimg/', '/storage/img/contactimg/', $imagePath);
                        $products_contact = new ProductsContact();
                        $products_contact->products_id = $products->products_id;
                        $products_contact->url_img = $imagePath;
                        $products_contact->save();
                    }
                }
            }

            DB::commit(); // บันทึก Transaction
            return response()->json(['message' => 'Data saved successfully'], 200);
        } catch (\Exception $e) {
            DB::rollBack(); // ยกเลิกการบันทึกทั้งหมดหากมีข้อผิดพลาด
            return response()->json([
                'message' => 'An error occurred while processing the form.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function update_products_group_combo(Request $request)

    {
        $userId = auth()->id();

        // ส่งคำขอไปที่ API เพื่อสร้าง slug
        $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
            'product_name' => $request->product_name,
        ]);

        // ตรวจสอบว่าคำขอสำเร็จหรือไม่
        if (!$response->successful()) {
            return response()->json([
                'message' => 'Failed to generate slug',
                'error' => $response->body(),
            ], 500);
        }

        // ดึงค่า slug จาก API response
        $slug = $response->json()['product_params'] ?? null;

        if (!$slug) {
            return response()->json(['message' => 'Slug key not found in API response'], 500);
        }

        $request->validate([
            'product_name' => 'required|string|max:255',
            'detail' => 'required|string|max:255'
        ]);

        $products_id = $request->input('products_id');
        $products = Products::find($products_id);

        if (!$products) {
            return response()->json(['message' => 'Product not found'], 404);
        }


        try {
            $deletedCoverImageIds = $request->input('deletedCoverImageIds');
            $coverimg = $request->file('coverimg');
            // อัปเดตข้อมูลหลัก
            $products->update([
                'product_name' => $request->product_name,
                'detail' => $request->detail,
                'product_params' => $slug,
                'desciption_name' => $request->desciption_text,
                'highlight_name' => $request->highlight_text,
                'about_us_name' => $request->about_us_text,
                'special_offer_name' => $request->special_offer_text,
                'voucher_note_name' => $request->voucher_note_text,
                'contact_name' => $request->contact_text,
                'product_return_name' => $request->product_return_name,
                'product_return_policy_name' => $request->product_return_policy_name,
                'desciption_name_title' => $request->input('desciption_name_title'),
                'highlight_name_title' => $request->input('highlight_name_title'),
                'about_us_name_title' => $request->input('about_us_name_title'),
                'special_offer_name_title' => $request->input('special_offer_name_title'),
                'voucher_note_name_title' => $request->input('voucher_note_name_title'),
                'contact_name_title' => $request->input('contact_name_title'),
                'product_return_name_title' => $request->input('product_return_name_title'),
                'product_return_policy_name_title' => $request->input('product_return_policy_name_title'),
                'user_id_update' =>  $userId
            ]);

            // รับข้อมูลสินค้าใหม่ที่ส่งมาจากฟอร์ม
            $productsData = json_decode($request->input('products'), true);
            $existingProducts = ProductsGroupComboList::where('list_products_id', $products['products_id'])
                ->pluck('products_id')
                ->toArray();

            // สร้างรายการ products_id ใหม่ที่ต้องคงไว้
            $productsIdsToKeep = array_column($productsData, 'products_id');

            // ✅ ลบสินค้าที่ไม่มีในรายการใหม่
            ProductsGroupComboList::where('list_products_id', $products['products_id'])
                ->whereNotIn('products_id', $productsIdsToKeep)
                ->delete();

            // ✅ อัปเดตหรือเพิ่มสินค้าใหม่
            if (!empty($productsData)) {
                foreach ($productsData as $product) {

                    $pro = Products::find($product['products_id']);
                    $pro->product_params = $slug;

                    $pro->save();

                    ProductsGroupComboList::updateOrCreate(
                        [
                            'list_products_id' => $products['products_id'],
                            'products_id' => $product['products_id']
                        ],
                        [
                            'tags' => $product['tags'],
                            'order' => $product['order'] ?? 999,
                        ]
                    );
                }
            }


            if ($request->hasFile('coverimg')) {
                foreach ($coverimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/coverimg', 'public');
                        $imagePath = str_replace('img/coverimg/', '/storage/img/coverimg/', $imagePath);
                        $products_desciptionimg = new ProductCoverImg();
                        $products_desciptionimg->products_id = $products->products_id;
                        $products_desciptionimg->url_img = $imagePath;
                        $products_desciptionimg->save();
                    }
                }
            }

            if ($deletedCoverImageIds) {
                foreach ($deletedCoverImageIds as $key => $name) {
                    $product_cover_img = ProductCoverImg::find($name);
                    $imagePath = str_replace('/storage/img/coverimg/', 'img/coverimg/', $product_cover_img->url_img);
                    if (Storage::disk('public')->exists($imagePath)) {
                        Storage::disk('public')->delete($imagePath);
                    }
                    $product_cover_img->delete();
                }
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }
    public function delete_products_group_combo($id)
    {
        try {
            // ค้นหาประเภทสินค้าตาม ID
            $products = Products::findOrFail($id);

            // ลบข้อมูลที่เชื่อมโยงใน ProductsGroupComboList
            ProductsGroupComboList::where('list_products_id', $id)->delete();

            // ลบข้อมูลที่เชื่อมโยงใน ProductsGroupComboPicture
            ProductCoverImg::where('products_id', $id)->delete();

            // ลบข้อมูลใน ProductsGroupCombo
            $products->delete();

            return response()->json(['message' => 'ลบข้อมูลสำเร็จ'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'เกิดข้อผิดพลาดในการลบข้อมูล', 'error' => $e->getMessage()], 500);
        }
    }

    public function products_group_combo_list($id, Request $request)
    {
        $products_group_combo_list = ProductsGroupComboList::join('products', 'products_group_combo_list.products_id', '=', 'products.products_id') // ✅ JOIN กับ products
        ->where('products_group_combo_list.list_products_id', $id)
            ->select(
                'products_group_combo_list.*',
                'products.code_products' // ✅ เพิ่มรหัสสินค้า
            )
            ->paginate(10);

        return view('GroupCombo.list', compact('products_group_combo_list', 'id'));
    }



    public function post_status_home(Request $request)
    {
        // ตรวจสอบข้อมูลที่ส่งมา
        $selectedImageId = $request->input('selected_image_id');

        if (!$selectedImageId) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid image ID.'
            ], 400); // HTTP Status 400: Bad Request
        }

        try {
            // อัปเดตสถานะรูปภาพ
            $product_cover_img = ProductCoverImg::find($selectedImageId);

            $updateStatus = ProductCoverImg::where('products_id', $product_cover_img->products_id)->update(['status_home' => 0]);

            $product_cover_img->status_home = 1;
            $product_cover_img->save();

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully.'
            ]);
        } catch (\Exception $e) {
            // จัดการข้อผิดพลาด
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status.',
                'error' => $e->getMessage()
            ], 500); // HTTP Status 500: Internal Server Error
        }
    }
}
