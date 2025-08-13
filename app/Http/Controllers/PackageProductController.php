<?php

namespace App\Http\Controllers;

use App\Models\CurrencyUob;
use App\Models\FormProduct;
use App\Models\GlobalModel;
use App\Models\GroupProduct;
use App\Models\MainCategories;
use App\Models\MainSubCategories1;
use App\Models\MainSubCategories2;
use App\Models\MainSubCategories3;
use App\Models\MainSubCategories4;
use App\Models\PackageProduct;
use App\Models\PackageProductCoverImg;
use App\Models\PackageProductList;
use App\Models\Partner;
use App\Models\Products;
use App\Models\Products_Plans;
use App\Models\ProductsTage;
use App\Models\ProductType;
use App\Models\JTR;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PackageProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function package_product_dashboard(Request $request)
    {

        $package = PackageProduct::query();
        $total_price = $package->sum('price');

        $search = $request->search;
        if (!is_null($search)) {
            $package->where('name', 'LIKE', "%{$search}%"); // ใช้ LIKE เพื่อค้นหาคำที่ใกล้เคียง
        }
        $count = $package->count();
        $user = Auth::user();
        $package_product = $package->with('user')->paginate(10);

        return view('package_product.dashboard', compact('count', 'package_product', 'search', 'total_price','user'));
    }

    public function package_product_list($id, Request $request)
    {

        $package_product_list = PackageProductList::where('package_product_id', $id)->paginate(10); // เปลี่ยนจาก get() เป็น paginate()

        return view('package_product.list', compact('id', 'package_product_list'));
    }

    public function package_product_add(Request $request)
    {
        $products = Products::whereNotIn('source', ['comboJTR', 'jtr'])->get();

        // ดึงข้อมูลสินค้าทั้งหมดจากฐานข้อมูล
        $product_trip = Products::orderBy('product_name', 'asc')->get();
        $product_trip_other = Products::orderBy('product_name', 'asc')->get();
        $products_plans = Products_Plans::orderBy('products_id', 'asc')->get();
        $currency_uob = CurrencyUob::all();
        return view('package_product.add', compact('products', 'products_plans', 'product_trip', 'currency_uob'));
    }

    public function post_package_product_add(Request $request)
    {
        $userId = auth()->id();

        $validatedData = $request->validate([
            'package_product_name' => 'required|string|max:255|unique:package_product,name',

        ]);
        $desciption_name = $request->desciption_text;
        $highlight_name = $request->highlight_text;
        $about_us_name = $request->about_us_text;
        $special_offer_name = $request->special_offer_text;
        $voucher_note_name = $request->voucher_note_text;
        $contact_name = $request->contact_text;
        $product_return_name = $request->product_return_name;
        $product_return_policy_name = $request->product_return_policy_name;
        $desciption_name_title = $request->desciption_name_title;
        $highlight_name_title = $request->highlight_name_title;
        $about_us_name_title = $request->about_us_name_title;
        $special_offer_name_title = $request->special_offer_name_title;
        $voucher_note_name_title = $request->voucher_note_name_title;
        $contact_name_title = $request->contact_name_title;
        $product_return_name_title = $request->product_return_name_title;
        $product_return_policy_name_title = $request->product_return_policy_name_title;
        $coverimg = $request->file('coverimg');

        // ส่งคำขอ HTTP เพื่อสร้าง slug
        $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
            'product_name' => $request->package_product_name,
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

        try {

            // Create new PackageProduct
            $packageProduct = new PackageProduct();
            $packageProduct->name = $request->package_product_name;
            $packageProduct->package_product_params = $slug;
            $packageProduct->desciption_name = $desciption_name;
            $packageProduct->highlight_name = $highlight_name;
            $packageProduct->about_us_name = $about_us_name;
            $packageProduct->special_offer_name = $special_offer_name;
            $packageProduct->voucher_note_name = $voucher_note_name;
            $packageProduct->contact_name = $contact_name;
            $packageProduct->product_return_name = $product_return_name;
            $packageProduct->product_return_policy_name = $product_return_policy_name;
            $packageProduct->desciption_name_title = $desciption_name_title;
            $packageProduct->highlight_name_title = $highlight_name_title;
            $packageProduct->about_us_name_title = $about_us_name_title;
            $packageProduct->special_offer_name_title = $special_offer_name_title;
            $packageProduct->voucher_note_name_title = $voucher_note_name_title;
            $packageProduct->contact_name_title = $contact_name_title;
            $packageProduct->product_return_name_title = $product_return_name_title;
            $packageProduct->product_return_policy_name_title = $product_return_policy_name_title;
            $packageProduct->tags = $request->tags;
            $packageProduct->price = $request->totalPriceDisplay;
            $packageProduct->final_discount = $request->final_discount;

            $packageProduct->status = 0;
            $packageProduct->status_confirm = 0;
            $packageProduct->user_id = $userId;
            $packageProduct->save();

            // แปลง JSON เป็น array
            $productsPlans = json_decode($request->products_plans, true);

            // วนลูปบันทึกข้อมูลแผนสินค้า
            foreach ($productsPlans as $products_plan) {
                $packageProductList = new PackageProductList();
                $packageProductList->package_product_id = $packageProduct->package_product_id;
                $packageProductList->products_id = $products_plan['products_id'];
                $packageProductList->products_plans_id = $products_plan['products_plans_id'];
                $packageProductList->qty = $products_plan['qty'];
                $packageProductList->initial_price = $products_plan['initial_price'];
                $packageProductList->discount = !empty($products_plan['discount']) ? $products_plan['discount'] : 0;
                $packageProductList->discount_baht = !empty($products_plan['discount_baht']) ? $products_plan['discount_baht'] : 0;
                $packageProductList->calculated_price = $products_plan['total_price'];
                $packageProductList->save();
            }


            if ($request->hasFile('coverimg')) {
                foreach ($coverimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/coverimg', 'public');
                        $imagePath = str_replace('img/coverimg/', '/storage/img/coverimg/', $imagePath);
                        $package_product_cover_img = new PackageProductCoverImg();
                        $package_product_cover_img->package_product_id = $packageProduct->package_product_id;
                        $package_product_cover_img->url_img = $imagePath;
                        $package_product_cover_img->save();
                    }
                }
            }

            \DB::commit(); // Commit the transaction
            return response()->json(['message' => 'Successfully added package product']);
        } catch (\Exception $e) {
            \DB::rollBack(); // Rollback in case of any error
            return response()->json([
                'message' => 'An error occurred',
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ], 500);
        }
    }

    public function package_product_edit($id)
    {
        // ดึงข้อมูลแพ็คเกจที่ต้องการแก้ไข
        $packageProduct = PackageProduct::findOrFail($id);
        $package_product_cover_img = PackageProductCoverImg::where('package_product_id', $id)->get();
        $products = Products::whereNotIn('source', ['comboJTR', 'jtr'])
            ->get();

        $products_plans = Products_Plans::all();
        $package_product_list = PackageProductList::where('package_product_id', $id)->get(); // ดึงข้อมูลสินค้าทั้งหมด

        return view('package_product.edit', compact('packageProduct', 'products', 'products_plans', 'package_product_list', 'package_product_cover_img'));
    }

    public function post_package_product_edit(Request $request)
    {
        $userId = auth()->id();

        // Validate ข้อมูล
        $validatedData = $request->validate([
            'package_product_name' => 'required|string|max:255|'
        ]);

        // ส่งคำขอ HTTP เพื่อสร้าง slug
        $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
            'product_name' => $request->package_product_name,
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
        $package_product_id = $request->input('package_product_id');
        $packageProduct = PackageProduct::find($package_product_id);

        if (!$packageProduct) {
            return response()->json(['message' => 'Package Product not found'], 404);
        }

        try {

            // Find the existing package product or create a new one

            $deletedCoverImageIds = $request->input('deletedCoverImageIds');
            $coverimg = $request->file('coverimg');

            $packageProduct->update([
                'name' => $request->package_product_name,
                'package_product_params' => $slug,
                'price' => $request->totalPriceDisplay,
                'final_discount' => $request->final_discount,
                'desciption_name' => $request->desciption_text,
                'highlight_name' => $request->highlight_text,
                'about_us_name' => $request->about_us_text,
                'special_offer_name' => $request->special_offer_text,
                'voucher_note_name' => $request->voucher_note_text,
                'contact_name' => $request->contact_text,
                'product_return_name' => $request->product_return_name,
                'product_return_policy_name' => $request->product_return_policy_name,
                'desciption_name_title' => $request->desciption_name_title,
                'highlight_name_title' => $request->highlight_name_title,
                'about_us_name_title' => $request->about_us_name_title,
                'special_offer_name_title' => $request->special_offer_name_title,
                'voucher_note_name_title' => $request->voucher_note_name_title,
                'contact_name_title' => $request->contact_name_title,
                'product_return_name_title' => $request->product_return_name_title,
                'product_return_policy_name_title' => $request->product_return_policy_name_title,
                'tags' => $request->tags,
                'user_id_edit' => $userId
            ]);

            $productsPlans = json_decode($request->products_plans, true);

            // ลบเรคคอร์ดเก่าที่ไม่อยู่ใน $productsPlans
            $existingIds = collect($productsPlans)->pluck('products_id')->all();
            PackageProductList::where('package_product_id', $packageProduct->package_product_id)
                ->whereNotIn('products_id', $existingIds)
                ->delete();

            // อัปเดตหรือสร้าง PackageProductList ตาม index เดิม
            foreach ($productsPlans as $plan) {
                PackageProductList::updateOrCreate(
                    [
                        'package_product_id' => $packageProduct->package_product_id, // ใช้จาก $packageProduct
                        'products_id' => $plan['products_id'],
                        'products_plans_id' => $plan['products_plans_id'],
                    ],
                    [
                        'qty' => $plan['qty'],
                        'initial_price' => $plan['initial_price'],
                        'discount_baht' => $plan['discount_baht'],
                        'calculated_price' => $plan['total_price']
                    ]
                );
            }



            // การจัดการภาพ coverimg
            if ($request->hasFile('coverimg')) {
                foreach ($request->file('coverimg') as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/coverimg', 'public');
                        $imagePath = str_replace('img/coverimg/', '/storage/img/coverimg/', $imagePath);
                        $packageProductCoverImg = new PackageProductCoverImg();
                        $packageProductCoverImg->package_product_id = $packageProduct->package_product_id;
                        $packageProductCoverImg->url_img = $imagePath;
                        $packageProductCoverImg->save();
                    }
                }
            }

            // การลบภาพ coverimg
            if ($request->has('deletedCoverImageIds')) {
                $deletedCoverImageIds = $request->deletedCoverImageIds;
                foreach ($deletedCoverImageIds as $imageId) {
                    $packageProductCoverImg = PackageProductCoverImg::find($imageId);
                    $imagePath = str_replace('/storage/img/coverimg/', 'img/coverimg/', $packageProductCoverImg->url_img);
                    if (Storage::disk('public')->exists($imagePath)) {
                        Storage::disk('public')->delete($imagePath);
                    }
                    $packageProductCoverImg->delete();
                }
            }

            return response()->json(['message' => 'แก้ไขแพ็คเกจสินค้าเรียบร้อยแล้ว']);
        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json([
                'message' => 'เกิดข้อผิดพลาด',
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ], 500);
        }
    }


    public function deletepackage_product($id)
    {
        try {
            $package_product = PackageProduct::find($id);

            if (!$package_product) {
                return response()->json(['message' => __('Not_found')], 404);
            }

            $package_product->delete();

            return response()->json(['message' => __('Delete_successfully')], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
        }
    }

    public function delete_package_product($id)
    {
        try {
            // ค้นหาประเภทสินค้าตาม ID
            $package_product = PackageProduct::findOrFail($id);

            // ลบข้อมูลที่เชื่อมโยงใน ProductsGroupComboList
            PackageProductList::where('package_product_id', $id)->delete();

            // ลบข้อมูลที่เชื่อมโยงใน ProductsGroupComboPicture
            PackageProductCoverImg::where('package_product_id', $id)->delete();

            // ลบข้อมูลใน ProductsGroupCombo
            $package_product->delete();

            return response()->json(['message' => 'ลบข้อมูลสำเร็จ'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'เกิดข้อผิดพลาดในการลบข้อมูล', 'error' => $e->getMessage()], 500);
        }
    }

    public function post_package_pic_status_home(Request $request)
    {
        $selectedImageId = $request->input('selected_image_id');

        if (!$selectedImageId) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid image ID.'
            ], 400);
        }

        try {
            // Start a transaction
            DB::beginTransaction();

            $package_product_cover_img = PackageProductCoverImg::findOrFail($selectedImageId);

            // Reset all status_home to 0 for this package
            PackageProductCoverImg::where('package_product_id', $package_product_cover_img->package_product_id)
                ->update(['status_home' => 0]);

            // Set selected image status to 1
            $package_product_cover_img->status_home = 1;
            $package_product_cover_img->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function post_update_package_status(Request $request)
    {
        $package_productId = $request->package_productId;
        $status = $request->status;
        $status_package_product = 0;

        if ($status == "Online") {
            $status_package_product = 1;
        }

        $update = PackageProduct::find($package_productId);
        $update->status = $status_package_product;
        $update->save();

        return response()->json(['message' => 'Form submitted successfully']);
    }

    public function post_update_package_statustomaster(Request $request)
    {
        $package_productId = $request->package_productId;
        $status = $request->status;
        $status_package_product = 0;

        if ($status == "Online") {
            $status_package_product = 1;
        }

        $update = PackageProduct::find($package_productId);
        $update->status_confirm = $status_package_product;
        $update->save();

        return response()->json(['message' => 'Form submitted successfully']);
    }

    public function addgroupbyproduct(Request $request)
    {
        $products = Products::all(); // ดึงข้อมูลสินค้าทั้งหมดจากฐานข้อมูล
        $products_plans = Products::all(); // ดึงข้อมูลสินค้าทั้งหมดจากฐานข้อมูล
        $product_trip = Products::all();
        $products_tage = Products::all();
        return view('package.addgroupbyproduct', compact('products', 'products_plans', 'product_trip', 'products_tage'));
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


    public function group_detail_edit(Request $request)
    {
        $products = Products::all(); // ดึงข้อมูลสินค้าทั้งหมดจากฐานข้อมูล
        $products_plans = Products::all(); // ดึงข้อมูลสินค้าทั้งหมดจากฐานข้อมูล
        $product_trip = Products::all();
        $products_tage = Products::all();

        return view('package_product.group_detail_package.edit', compact('product_trip', 'products_tage', 'products_plans', 'products'));
    }

    public function post_group_detail_edit(Request $request)
    {
        $userId = auth()->id();

        try {
            $products = json_decode($request->input('products'), true);

            foreach ($products as $product) {
                $productId = $product['product_trip_id'];
                $productPlanId = $product['product_trip_plan_id'];

                // อัปเดตข้อมูลในตาราง products
                Products::where('products_id', $productId)
                    ->update([
                        'desciption_name' => $request->desciption_text,
                        'highlight_name' => $request->highlight_text,
                        'about_us_name' => $request->about_us_text,
                        'special_offer_name' => $request->special_offer_text,
                        'voucher_note_name' => $request->voucher_note_text,
                        'contact_name' => $request->contact_text,
                        'product_return_name' => $request->product_return_name,
                        'product_return_policy_name' => $request->product_return_policy_name,
                        'user_id_update' => $userId,
                    ]);

                // อัปเดตข้อมูลในตาราง products_plans
                DB::table('products_plans')->where('products_plans_id', $productPlanId)
                    ->update([
                        'updated_at' => now()
                    ]);
            }

            return response()->json(['message' => 'บันทึกข้อมูลสำเร็จ'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()], 500);
        }
    }
}
