<?php

namespace App\Http\Controllers;

use App\Models\Coupons;
use App\Models\SpecialCoupon;
use App\Models\CouponsGroupProduct;
use App\Models\CouponsGroupProductNo;
use App\Models\CouponsProducts;
use App\Models\CouponsProductsNo;
use App\Models\GlobalModel;
use App\Models\GroupProduct;
use App\Models\ListProducts;
use App\Models\Products;
use App\Models\MainCategories;
use App\Models\CouponType;
use App\Models\CouponsCategory;
use App\Models\CouponsFunction;
// use App\Models\Products_Plans;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
// Log::info('ID: ' . $request->id); // สมมุติว่ามีฟิลด์ชื่อ id เข้ามาใน request
class CouponController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard_coupon(Request $request)
    {
        $search = $request->search;
        $search2 = $request->search2;
        // dd($search2);
        $DiscountType = CouponType::all();
        $CouponsCategory = CouponsCategory::all();
        $coupons = Coupons::orderby('created_at', 'DESC');
        if ($search != null) {
            $coupons->where('coupon_name', 'like', '%' . $search . '%');
        }
        if ($search2 != null) {
            $coupons->where('special_coupon', '=', $search2);
        }
        $coupons->whereNull('deleted_at');
        $coupons = $coupons->paginate(10);
        return view('coupon.dashboard' , compact('search','search2','coupons','DiscountType','CouponsCategory'));
    }
// ฟังก์ชั้นหน้า ตรง ADD
    public function add_coupon(Request $request)
    {

        $GlobalModel = new GlobalModel();

        // $products = ListProducts::join('products', 'list_products.products_id', '=', 'products.products_id')
        // ->select('list_products.*', 'products.*') // เลือกคอลัมน์จากทั้งสองตาราง หรือเลือกเฉพาะคอลัมน์ที่ต้องการ
        // ->where('products.status', '=', 1)

        // ->get();
        $products = [];
        $productsNo = [];
        $group_product = MainCategories::all();
        $CouponType = SpecialCoupon::orderBy('id')->get();

        // $DiscountType = $GlobalModel->get_DiscountType();
        $DiscountType = CouponType::all();


        return view('coupon.add', compact('DiscountType', 'products','productsNo', 'group_product', 'CouponType'));
    }

    public function edit_coupon($id, Request $request){

        $GlobalModel = new GlobalModel();
        $CouponType = SpecialCoupon::orderBy('id')->get();

        $group_product = MainCategories::all();
        $coupon = Coupons::find($id);

        $couponsProducts = CouponsProducts::where('coupons_id', $id)->get();
        $couponProducts = $couponsProducts->pluck('list_products_id')->all();
        $products = ListProducts::whereIn('list_products_id', $couponProducts)->get();

        $couponsProductsNo = CouponsProductsNo::where('coupons_id', $id)->get();
        $couponsProductsNo = $couponsProductsNo->pluck('list_products_id')->all();
        $productsNo = ListProducts::whereIn('list_products_id', $couponsProductsNo)->get();
        //  Log::info('productsinfo: ' . json_encode($productsNo));
        // Log::info('id: ' . $id);
        $couponsgroupproduct = CouponsGroupProduct::where('coupons_id', $id)->get();
        $couponsgroupproduct = $couponsgroupproduct->pluck('main_categories_id')->all();

        $couponsgroupproductNo = CouponsGroupProductNo::where('coupons_id', $id)->get();
        $couponsgroupproductNo = $couponsgroupproductNo->pluck('main_categories_id')->all();

        $couponsProducts = CouponsProducts::where('coupons_id', $id)->get();

        // $DiscountType = $GlobalModel->get_DiscountType();
        $DiscountType = CouponType::get();
        // dd($CouponsCategory);
        // $DiscountType = CouponType::where('id',$coupon->discount_type)->get();
        // dd($DiscountType);

        // dd($couponsProductsNo);

        return view('coupon.edit', compact('id','products','productsNo','group_product','CouponType','DiscountType','coupon','couponProducts','couponsProductsNo','couponsgroupproduct','couponsgroupproductNo'));
    }
    public function search_coupon(Request $request) {
        try {
            $query = $request->input('q');
            $page = $request->input('page', 1);
            $ids = $request->input('ids');

            // จัดการ ids
            if (is_array($ids)) {
                // ถ้า ids เป็น array ของ objects ดึง list_products_id
                $ids = array_map(function($item) {
                    return is_array($item) ? $item['list_products_id'] : $item;
                }, $ids);


            } elseif (is_string($ids) && !empty($ids)) {
                // ถ้า ids เป็น string เช่น "9,10"
                $ids = explode(',', $ids);
            } else {
                $ids = [];
            }

            Log::info('search_coupon accessed', [
                'query' => $query,
                'ids' => $ids,
                'page' => $page
            ]);

            $productsQuery = ListProducts::query();
            // $productsQuery = ListProducts::join('products_plans', 'list_products.products_plans_id', '=', 'products_plans.products_plans_id')
            // ->where('products_plans.original_amount', '>', 0);
            if (!empty($ids)) {
                $productsQuery->whereIn('list_products_id', $ids);
            } elseif ($query !== null && $query !== '') {
                $productsQuery->where('name_product', 'like', "%{$query}%")
                    ->orWhere('code_products', 'like', "%{$query}%")
                    ->orWhere('code_products_plans', 'like', "%{$query}%");
            }
            else {
                $productsQuery->orderBy('list_products_id')->take(100);
            }

            $products = $productsQuery->paginate(100);

            $formattedItems = $products->map(function ($product) {
                return [
                    'id' => $product->list_products_id,
                    'text' => ($product->code_products_plans && $product->code_products_plans !== '0'
                        ? "[{$product->code_products_plans}]"
                        : "[{$product->code_products}]") . " {$product->name_product}"
                ];
            });

            // Log::info('search_coupon results', [
            //     'query' => $query,
            //     'ids' => $ids,
            //     'page' => $page,
            //     'items' => $formattedItems->toArray()
            // ]);

            return response()->json([
                'items' => $formattedItems,
                'more' => $products->hasMorePages()
            ]);
        } catch (\Exception $e) {
            Log::error('search_coupon error: ' . $e->getMessage());
            return response()->json(['error' => 'Server error'], 500);
        }
    }

    public function post_add_coupon(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'tags' => 'nullable|string', // Tags จะถูกส่งเป็น JSON string
                'couponName' => 'required|unique:coupons,coupon_name',  // ยกเว้น ID ปัจจุบัน
            ], [
                'couponName.unique' => 'ชื่อคูปองนี้มีอยู่ในระบบแล้ว',
            ]);
            $couponName = $request->input('couponName');
            $discountType = $request->input('discountType');
            $discountAmount = $request->input('discountAmount');
            $maxDiscount = $request->input('maxDiscount');
            $couponStartDate = $request->input('couponStartDate');
            $couponStartTime = $request->input('couponStartTime');
            $couponEndDate = $request->input('couponEndDate');
            $couponEndTime = $request->input('couponEndTime');
            $packageData = json_decode($request->input('packageData'), true);
            $products = $request->input('products', []);
            $productsNo = $request->input('productsNo', []);
            $groupProduct = $request->input('groupProduct', []);
            $groupProductNo = $request->input('groupProductNo', []);
            $detail = $request->input('detail');
            $minimum_order = $request->input('minimum_order');
            $maximum_order = $request->input('maximum_order');
            $limitPerCoupon = $request->input('limitPerCoupon');
            $limitPerPerson = $request->input('limitPerPerson');
            $limitProduct = $request->input('limitProduct');
            $statusCheckbox = $request->input('checkbox');
            $specialCoupon = $request->input('specialCoupon');

            $coupons = new Coupons();
            $coupons->coupon_name = $couponName;
            $coupons->discount_type = $discountType;
            $coupons->discount_amount = $discountAmount;
            $coupons->max_discount = $maxDiscount;
            $coupons->coupon_start_date = $couponStartDate;
            $coupons->coupon_start_time = $couponStartTime;
            $coupons->coupon_end_date = $couponEndDate;
            $coupons->coupon_end_time = $couponEndTime;
            $coupons->coupon_end_time = $couponEndTime;
            $coupons->detail = $detail;
            $coupons->minimum_order = $minimum_order;
            $coupons->maximum_order = $maximum_order;
            $coupons->limit_product = $limitProduct;
            $coupons->limit_per_person = $limitPerPerson;
            $coupons->limit_per_coupon = $limitPerCoupon;
            $coupons->limit_per_coupon = $limitPerCoupon;
            $coupons->remaining_coupons = $limitPerCoupon;
            $coupons->status_checkbox = $statusCheckbox;
            $coupons->special_coupon = $specialCoupon;
            $coupons->save();

            if ($products) {
                foreach ($products as $key => $name) {
                    $coupons_products = new CouponsProducts();
                    $coupons_products->coupons_id = $coupons->coupons_id;
                    $coupons_products->list_products_id = $name;
                    $coupons_products->save();
                }
            }
            if ($packageData) {
                foreach ($packageData as $key => $name) {
                    $coupons_fee = new CouponsFunction();
                    $coupons_fee->coupons_id = $coupons->coupons_id;
                    $coupons_fee->list_products_1 = isset($name['package1']) ? implode(',', $name['package1']) : null;
                    $coupons_fee->list_products_2 = isset($name['package2']) ? implode(',', $name['package2']) : null;
                    $coupons_fee->list_products_free = isset($name['packageFree']) ? implode(',', $name['packageFree']) : null;
                    $coupons_fee->status = 1;
                    $coupons_fee->save();
                }
            }
            if ($productsNo) {
                foreach ($productsNo as $key => $name) {
                    $coupons_products_no = new CouponsProductsNo();
                    $coupons_products_no->coupons_id = $coupons->coupons_id;
                    $coupons_products_no->list_products_id = $name;
                    $coupons_products_no->save();
                }
            }

            if ($groupProduct) {
                foreach ($groupProduct as $key => $name) {
                    $coupons_group = new CouponsGroupProduct();
                    $coupons_group->coupons_id = $coupons->coupons_id;
                    $coupons_group->main_categories_id = $name;
                    $coupons_group->save();
                }
            }

            if ($groupProductNo) {
                foreach ($groupProductNo as $key => $name) {
                    $coupons_group_no = new CouponsGroupProductNo();
                    $coupons_group_no->coupons_id = $coupons->coupons_id;
                    $coupons_group_no->main_categories_id = $name;
                    $coupons_group_no->save();
                }
            }
            return response()->json(['message' => 'Form submitted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }
    public function post_edit_coupon(Request $request){
        try {

            $coupons_id = $request->input('coupons_id');
            $couponName = $request->input('couponName');
            $discountType = $request->input('discountType');
            $discountAmount = $request->input('discountAmount');
            $maxDiscount = $request->input('maxDiscount');
            $minimumOrder = $request->input('minimumOrder');
            $maximumOrder = $request->input('maximumOrder');
            $couponStartDate = $request->input('couponStartDate');
            $couponStartTime = $request->input('couponStartTime');
            $couponEndDate = $request->input('couponEndDate');
            $couponEndTime = $request->input('couponEndTime');
            $products = $request->input('products', []); // Default to an empty array if not set
            $productsNo = $request->input('productsNo', []);
            $groupProduct = $request->input('groupProduct', []);
            $groupProductNo = $request->input('groupProductNo', []);
            $detail = $request->input('detail');
            $limitPerCoupon = $request->input('limitPerCoupon');
            $limitPerPerson = $request->input('limitPerPerson');
            $limitProduct = $request->input('limitProduct');
            $couponUsed = $request->input('couponUsed');
            $statusCheckbox = $request->input('checkbox');
            $specialCoupon = $request->input('specialCoupon');

            $coupons = Coupons::find($coupons_id);
            $coupons->coupon_name = $couponName;
            $coupons->discount_type = $discountType;
            $coupons->discount_amount = $discountAmount;
            $coupons->max_discount = $maxDiscount;
            $coupons->minimum_order = $minimumOrder;
            $coupons->maximum_order = $maximumOrder;
            $coupons->coupon_start_date = $couponStartDate;
            $coupons->coupon_start_time = $couponStartTime;
            $coupons->coupon_end_date = $couponEndDate;
            $coupons->coupon_end_time = $couponEndTime;
            $coupons->detail = $detail;
            $coupons->limit_per_person = $limitPerPerson;
            $coupons->limit_per_coupon = $limitPerCoupon;
            $coupons->remaining_coupons = ($limitPerCoupon - $couponUsed);
            $coupons->limit_product = $limitProduct;
            $coupons->status_checkbox = $statusCheckbox;
            $coupons->special_coupon = $specialCoupon;
            $coupons->save();

            $coupons_product = CouponsProducts::where('coupons_id',$coupons_id)->delete();
            if ($products) {
                foreach ($products as $key => $name) {
                    $coupons_products = new CouponsProducts();
                    $coupons_products->coupons_id = $coupons->coupons_id;
                    $coupons_products->list_products_id = $name;
                    $coupons_products->save();
                }
            }

            $coupons_product_no = CouponsProductsNo::where('coupons_id',$coupons_id)->delete();
            if ($productsNo) {
                foreach ($productsNo as $key => $name) {
                    $coupons_products_no = new CouponsProductsNo();
                    $coupons_products_no->coupons_id = $coupons->coupons_id;
                    $coupons_products_no->list_products_id = $name;
                    $coupons_products_no->save();
                }
            }

            $coupons_groups = CouponsGroupProduct::where('coupons_id',$coupons_id)->delete();
            if ($groupProduct) {
                foreach ($groupProduct as $key => $name) {
                    $coupons_group = new CouponsGroupProduct();
                    $coupons_group->coupons_id = $coupons->coupons_id;
                    $coupons_group->main_categories_id = $name;
                    $coupons_group->save();
                }
            }

            $coupons_groups_no = CouponsGroupProductNo::where('coupons_id',$coupons_id)->delete();
            if ($groupProductNo) {
                foreach ($groupProductNo as $key => $name) {
                    $coupons_group_no = new CouponsGroupProductNo();
                    $coupons_group_no->coupons_id = $coupons->coupons_id;
                    $coupons_group_no->main_categories_id = $name;
                    $coupons_group_no->save();
                }
            }

            return response()->json(['message' => 'Form submitted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }
    public function delete_coupon(Request $request)
    {
        try {
            // ค้นหา CouponsProducts ตาม ID ที่ส่งมาจาก Request
            $coupons_products = Coupons::find($request->id);
            // ตรวจสอบว่าพบรายการหรือไม่
            if ($coupons_products) {
                // $coupons_products->delete(); // ลบรายการ
                $coupons_products->deleted_at = now();
                $coupons_products->save();
                return response()->json(['message' => 'Coupon product deleted successfully.'], 200);
            } else {
                return response()->json(['message' => 'Coupon product not found.'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }
    public function post_update_coupons_status(Request $request){
        $productId = $request->productId;
        $status = $request->status;
        $status_product = 0;

        if($status == "Online"){
            $status_product = 1;
        }

        $upadete = Coupons::find($productId);
        $upadete->status = $status_product;
        $upadete->save();

        return response()->json(['message' => 'Form submitted successfully']);


    }

    public function post_update_coupons_status_home(Request $request){
        $productId = $request->productId;
        $status = $request->status;
        $status_to_home = 0;

        if($status == "Online"){
            $status_to_home = 1;
        }

        $upadete = Coupons::find($productId);
        $upadete->status_to_home = $status_to_home;
        $upadete->save();

        return response()->json(['message' => 'Form submitted successfully']);


    }

    public function dashboard_category(Request $request)
    {
        $search = $request->search;
        $search2 = $request->search2;
        $CouponsCategory = CouponsCategory::orderby('id', 'ASC');
        if ($search != null) {
            $CouponsCategory->where('name', 'like', '%' . $search . '%');
        }
        $CouponsCategory = $CouponsCategory->paginate(10);
        return view('coupon.category' , compact('search','CouponsCategory'));
    }

    public function add_category(Request $request)
    {

        $GlobalModel = new GlobalModel();

        $coupons_category = CouponsCategory::all();

        return view('coupon.categoryAdd', compact('coupons_category'));
    }

    public function post_add_category(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'tags' => 'nullable|string', // Tags จะถูกส่งเป็น JSON string
                'name' => 'required|unique:coupons_category,name',  // ยกเว้น ID ปัจจุบัน
            ], [
                'name.unique' => 'ชื่อคูปองนี้มีอยู่ในระบบแล้ว',
            ]);
            $name = $request->input('name');
            $detail = $request->input('detail');

            $CouponsCategory = new CouponsCategory();
            $CouponsCategory->name = $name;
            $CouponsCategory->detail = $detail;
            $CouponsCategory->save();
            return response()->json(['message' => 'Form submitted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }

    public function post_update_category_status(Request $request){
        $productId = $request->productId;
        $status = $request->status;
        $status_product = 0;

        if($status == "Online"){
            $status_product = 1;
        }

        $upadete = CouponsCategory::find($productId);
        $upadete->status = $status_product;
        $upadete->save();

        return response()->json(['message' => 'Form submitted successfully']);


    }

    public function edit_category($id, Request $request){

        $CouponsCategory = CouponsCategory::find($id);

        return view('coupon.categoryEdit', compact('id','CouponsCategory'));
    }

    public function post_edit_category(Request $request){
        try {
            $categoryId = $request->input('categoryId');
            $categoryName = $request->input('categoryName');
            $categoryDetail = $request->input('categoryDetail');

            $category = CouponsCategory::find($categoryId);
            $category->name = $categoryName;
            $category->detail = $categoryDetail;
            $category->save();

            return response()->json(['message' => 'Form submitted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }
    public function delete_category(Request $request)
    {
        try {
            // ค้นหา CouponsProducts ตาม ID ที่ส่งมาจาก Request
            $category_products = CouponsCategory::find($request->id);

            // ตรวจสอบว่าพบรายการหรือไม่
            if ($category_products) {
                $category_products->delete(); // ลบรายการ
                return response()->json(['message' => 'Coupon product deleted successfully.'], 200);
            } else {
                return response()->json(['message' => 'Coupon product not found.'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }
}
