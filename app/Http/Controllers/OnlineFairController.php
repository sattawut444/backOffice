<?php

namespace App\Http\Controllers;

use App\Models\OnlineFairPage;
use App\Models\OnlineFairRecommendedJapanallpassHeader;
use App\Models\OnlineFairPopularCities;
use App\Models\OnlineFairRecommendedJapanallpass;
use App\Models\TripPlanner;
use App\Models\ProvinceTrip;
use App\Models\Products;
use App\Models\OnlineFairRecommendedProducts;
use App\Models\GlobalModel;
use App\Http\Controllers\HomeController;
use App\Models\User;
use App\Models\OnlineFairEditLogs;
use App\Models\Coupons;
use App\Models\OnlineFairCoupons;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\ApiController;


class OnlineFairController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function online_fair_dashboard(Request $request)
    {
        $search = $request->search;
        $online_fair = OnlineFairPage::query();
        if ($search != null) {
            $online_fair = $online_fair->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('slug', 'like', '%' . $search . '%');
            });
        }
        $count = $online_fair->count();
        $online_fair = $online_fair->paginate(10);

        foreach ($online_fair as $item) {
            $item->user = User::where("id", "=", $item->created_by)->first();
            $item->edit_logs = OnlineFairEditLogs::join("users", "online_fair_edit_logs.updated_by", "=", "users.id")
                ->where("online_fair_page_id", "=", $item->online_fair_page_id)
                ->orderByDesc("online_fair_edit_logs.created_at")
                ->get(["online_fair_edit_logs.*", "users.firstname", "users.lastname"]);
        }

        $NOOXS_CLIENT_URL = env('NOOXS_CLIENT_URL');
        $GlobalModel = new GlobalModel();
        return view('online_fair.dashboard', compact("online_fair", "NOOXS_CLIENT_URL", "GlobalModel", 'count', 'search'));
    }

    public function add_online_fair(Request $request)
    {
        $provinces = ProvinceTrip::all();
        $tripplanners = TripPlanner::all();
        $products = Products::where('status', 1)
            ->where('status_confirm', 1)
            ->get();
        $coupons = Coupons::where("status", "=", 1)->get();
        return view('online_fair.add', compact("tripplanners", "provinces", "products", "coupons"));
    }

    public function store_online_fair(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('online_fair_page', 'slug'),
            ],
             // Validate banners (desktop & mobile)
            'header_banner.*' => 'nullable|image|mimes:webp',
            'header_banner_mobile.*' => 'nullable|image|mimes:webp',
            'popular_banner.*' => 'nullable|image|mimes:webp',
            'popular_banner_mobile.*' => 'nullable|image|mimes:webp',
            'recommended_banner.*' => 'nullable|image|mimes:webp',
            'recommended_banner_mobile.*' => 'nullable|image|mimes:webp',

            // Validate popular cities & recommended sections
            'popular_city' => 'required|array|min:1',
            'popular_city.*' => 'required|string',
            'recommended_city' => 'required|array|min:1',
            'recommended_city.*' => 'required|string',
            'popular_trips' => 'required|array|min:1',
            'recommended_trips' => 'required|array|min:1',

            // Validate recommended products
            'recommended_product_name' => 'required|array|min:1',
            'recommended_product_name.*' => 'required|string',
            'recommended_product_description.*' => 'required|string',
            'recommended_product_products' => 'required|array|min:1',
            'recommended_product_products.*' => 'required|array|min:1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput(); // Keeps the entered values in the form
        }

        try {
            // Start database transaction
            DB::beginTransaction();

            $HomeController = new HomeController();
            $auth = $HomeController->get_auth();
            $user_id = $auth->id;

            // Create Online Fair entry
            $onlineFair = OnlineFairPage::create([
                'name' => $request->name,
                'slug' => $request->slug,
                'created_by' => $user_id
            ]);


            if (!$onlineFair->online_fair_page_id) {
                throw new \Exception('Failed to create Online Fair entry.');
            }

            $onlineFairCoupons = OnlineFairCoupons::create([
                'online_fair_page_id' => $onlineFair->online_fair_page_id,
                'coupon_ids' => json_encode($request->group_coupons)
            ]);

            $api = new ApiController();
            $result_encrype_folder_name = $api->mod_dri($onlineFair->online_fair_page_id);

            /** ========== Handle JapanAllPass Head Banners ========== **/
            if ($request->hasFile('header_banner')) {
                foreach ($request->file('header_banner') as $key => $banner) {
                    if ($banner->isValid()) {
                        $filename = time() . '_' . $banner->getClientOriginalName();
                        $imageDirectory = 'images/online_fair/header/' . $result_encrype_folder_name;
                        $banner->move(public_path($imageDirectory), $filename);
                        $imagePath = $imageDirectory . '/' . $filename;

                        OnlineFairRecommendedJapanallpassHeader::create([
                            'online_fair_page_id' => $onlineFair->online_fair_page_id,
                            'banner_image' => $imagePath,
                            'trip_planner_id' => $request->header_trips[$key][0] ?? null,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                    }
                }
            }

            /** ========== Handle Popular Cities ========== **/
            foreach ($request->popular_city as $key => $city) {
                $imagePath = null;
                $imagePathMobile = null;

                if ($request->hasFile('popular_banner') && isset($request->file('popular_banner')[$key])) {
                    $banner = $request->file('popular_banner')[$key];
                    $filename = time() . '_' . $banner->getClientOriginalName();
                    $imageDirectory = 'images/online_fair/popular_cities/' . $result_encrype_folder_name;
                    $banner->move(public_path($imageDirectory), $filename);
                    $imagePath = $imageDirectory . '/' . $filename;
                }

                if ($request->hasFile('popular_banner_mobile') && isset($request->file('popular_banner_mobile')[$key])) {
                    $mobileBanner = $request->file('popular_banner_mobile')[$key];
                    $filenameMobile = time() . '_mobile_' . $mobileBanner->getClientOriginalName();
                    $mobileBanner->move(public_path($imageDirectory), $filenameMobile);
                    $imagePathMobile = $imageDirectory . '/' . $filenameMobile;
                }

                OnlineFairPopularCities::create([
                    'online_fair_page_id' => $onlineFair->online_fair_page_id,
                    'banner_image' => $imagePath,
                    'banner_image_mobile' => $imagePathMobile,
                    'province_trip_id' => $city,
                    'trip_planner_id' => json_encode(array_values($request->popular_trips[$key] ?? [])),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            /** ========== Handle Recommended Banners ========== **/
            foreach ($request->recommended_city as $key => $city) {
                $imagePath = null;
                $imagePathMobile = null;

                if ($request->hasFile('recommended_banner') && isset($request->file('recommended_banner')[$key])) {
                    $banner = $request->file('recommended_banner')[$key];
                    $filename = time() . '_' . $banner->getClientOriginalName();
                    $imageDirectory = 'images/online_fair/recommended/' . $result_encrype_folder_name;
                    $banner->move(public_path($imageDirectory), $filename);
                    $imagePath = $imageDirectory . '/' . $filename;
                }

                if ($request->hasFile('recommended_banner_mobile') && isset($request->file('recommended_banner_mobile')[$key])) {
                    $mobileBanner = $request->file('recommended_banner_mobile')[$key];
                    $filenameMobile = time() . '_mobile_' . $mobileBanner->getClientOriginalName();
                    $mobileBanner->move(public_path($imageDirectory), $filenameMobile);
                    $imagePathMobile = $imageDirectory . '/' . $filenameMobile;
                }

                OnlineFairRecommendedJapanallpass::create([
                    'online_fair_page_id' => $onlineFair->online_fair_page_id,
                    'banner_image' => $imagePath,
                    'banner_image_mobile' => $imagePathMobile,
                    'province_trip_id' => $city,
                    'trip_planner_id' => json_encode(array_values($request->recommended_trips[$key] ?? [])),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            foreach ($request->recommended_product_name as $key => $value) {
                OnlineFairRecommendedProducts::create([
                    'online_fair_page_id' => $onlineFair->online_fair_page_id,
                    'name' => $value,
                    'description' => $request->recommended_product_description[$key],
                    'products' => json_encode(array_values($request->recommended_product_products[$key] ?? [])),
                    'updated_at' => now()
                ]);
            }

            // Commit transaction
            DB::commit();

            return redirect()->route('online_fair_dashboard')->with('success', 'Online Fair added successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error during Online Fair creation', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to save Online Fair.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function edit_online_fair($id)
    {
        // Retrieve the online fair details by its ID
        $onlineFair = OnlineFairPage::findOrFail($id);

        // Fetch all related records for the online fair
        $onlineFairRecommendedJapanallpassHeader = OnlineFairRecommendedJapanallpassHeader::where('online_fair_page_id', $id)->get();  // Use get() to fetch all related headers
        $onlineFairPopularCities = OnlineFairPopularCities::where('online_fair_page_id', $id)->get();  // Use get() for popular cities
        $onlineFairRecommendedJapanallpass = OnlineFairRecommendedJapanallpass::where('online_fair_page_id', $id)->get();  // Use get() for recommended trips
        $onlineFairCoupons = OnlineFairCoupons:: where('online_fair_page_id', $id)->first();
        $OnlineFairRecommendedProducts = OnlineFairRecommendedProducts::where('online_fair_page_id', $id)->get();  // Use get() for recommended trips
        $tripplanners = TripPlanner::all();
        $provinces = ProvinceTrip::all();
        $products = Products::where('status', 1)
            ->where('status_confirm', 1)
            ->get();
        $GlobalModel = new GlobalModel();
        $coupons = Coupons::where("status", "=", 1)->get();
        // Pass the data to the view
        return view('online_fair.edit', compact(
            'onlineFair',
            'onlineFairRecommendedJapanallpassHeader',
            'onlineFairPopularCities',
            'onlineFairRecommendedJapanallpass',
            'onlineFairCoupons',
            'OnlineFairRecommendedProducts',
            'tripplanners',
            'provinces',
            'products',
            'GlobalModel',
            'coupons'
        ));
    }

    public function update_online_fair_status(Request $request)
    {
        try {
            $onlineFair = OnlineFairPage::find($request->id);
            $onlineFair->status = $request->status;
            $onlineFair->save();

            return response()->json(['success' => true, 'message' => 'Change status successfully']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to update status']);
        }
    }

    public function update_online_fair(Request $request, $id)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:online_fair_page,slug,' . $id . ',online_fair_page_id',

            // Validate banners (desktop & mobile)
            'header_banner.*' => 'nullable|image|mimes:webp',
            'header_banner_mobile.*' => 'nullable|image|mimes:webp',
            'popular_banner.*' => 'nullable|image|mimes:webp',
            'popular_banner_mobile.*' => 'nullable|image|mimes:webp',
            'recommended_banner.*' => 'nullable|image|mimes:webp',
            'recommended_banner_mobile.*' => 'nullable|image|mimes:webp',

            // Validate popular cities & recommended sections
            'popular_city' => 'required|array|min:1',
            'popular_city.*' => 'required|string',
            'recommended_city' => 'required|array|min:1',
            'recommended_city.*' => 'required|string',
            'popular_trips' => 'required|array|min:1',
            'recommended_trips' => 'required|array|min:1',

            // Validate recommended products
            'recommended_product_name' => 'required|array|min:1',
            'recommended_product_name.*' => 'required|string',
            'recommended_product_description.*' => 'required|string',
            'recommended_product_products' => 'required|array|min:1',
            'recommended_product_products.*' => 'required|array|min:1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Start transaction
            DB::beginTransaction();

            $onlineFair = OnlineFairPage::findOrFail($id);
            $onlineFair->update([
                'name' => $request->name,
                'slug' => $request->slug,
                'updated_at' => now()
            ]);

            $onlineFairCoupons = OnlineFairCoupons::updateOrCreate(
                ['online_fair_page_id' => $id],
                ['coupon_ids' => json_encode($request->group_coupons)]
            );
       

            Log::info('OnlineFair updated', ['onlineFair' => $onlineFair]);

            $api = new ApiController();
            $result_encrype_folder_name = $api->mod_dri($onlineFair->online_fair_page_id);

            /** ========== Handle JapanAllPass Head Banners ========== **/
            OnlineFairRecommendedJapanallpassHeader::where('online_fair_page_id', $id)->delete();
            foreach ($request->header_trips as $key => $value) {
                // เริ่ม Image path ที่ null ก่อนเริ่มแรก
                $imagePath = null;
                // เช็คว่าเป็นข้อมูลเก่ารึป่าว
                $imageOldPath = $request->existing_banner[$key] ?? null;

                //เช็คว่ารูปภาพมีรูปภาพใหม่เข้ามาแทนที่รูปภาพเก่าไหม ถ้ามี
                if ($request->hasFile("header_banner.$key")) {
                    if (!empty($imageOldPath) && File::exists(public_path($imageOldPath))) {
                        // ทำการลบไฟล์ภาพเก้าทิ้ง
                        File::delete(public_path($imageOldPath));
                    }
                    $banner = $request->file("header_banner.$key");
                    $filename = time() . '_' . $banner->getClientOriginalName();
                    $imageDirectory = 'images/online_fair/header/' . $result_encrype_folder_name;
                    // สร้างภาพในโปรเจคอันใหม่
                    $banner->move(public_path($imageDirectory), $filename);
                    // สร้าง path string อิงไปที่รูปภาพที่สร้าง
                    $imagePath = $imageDirectory . '/' . $filename;
                }

                // ทำการบันทึก Header
                OnlineFairRecommendedJapanallpassHeader::create([
                    'online_fair_page_id' => $id,
                    'banner_image' => $imagePath ?? $imageOldPath,
                    'trip_planner_id' => $value[0],
                    'updated_at' => now()
                ]);
            }
            ;

            /** ========== Handle Popular Cities ========== **/
            OnlineFairPopularCities::where('online_fair_page_id', $id)->delete();
            foreach ($request->popular_city as $key => $value) {
                $imagePath = null;
                $imagePathMobile = null;
                // เช็คว่าเป็นข้อมูลเก่ารึป่าว
                $imageOldPath = $request->existing_popular_banner[$key] ?? null;
                $imageOldPathMobile = $request->existing_popular_banner_mobile[$key] ?? null;

                if ($request->hasFile("popular_banner.$key")) {
                    if (!empty($imageOldPath) && File::exists(public_path($imageOldPath))) {
                        File::delete(public_path($imageOldPath));
                    }
                    $banner = $request->file("popular_banner.$key");
                    $filename = time() . '_' . $banner->getClientOriginalName();
                    $imageDirectory = 'images/online_fair/popular_cities/' . $result_encrype_folder_name;
                    $banner->move(public_path($imageDirectory), $filename);
                    $imagePath = $imageDirectory . '/' . $filename;
                }

                if ($request->hasFile("popular_banner_mobile.$key")) {
                    if (!empty($imageOldPathMobile) && File::exists(public_path($imageOldPathMobile))) {
                        File::delete(public_path($imageOldPathMobile));
                    }
                    $banner = $request->file("popular_banner_mobile.$key");
                    $filename = time() . '_' . $banner->getClientOriginalName();
                    $imageDirectory = 'images/online_fair/popular_cities/' . $result_encrype_folder_name;
                    $banner->move(public_path($imageDirectory), $filename);
                    $imagePathMobile = $imageDirectory . '/' . $filename;
                }

                Log::info("test tripplanner :", ['message' => $request->popular_trips[$key]]);

                OnlineFairPopularCities::create([
                    'online_fair_page_id' => $id,
                    'banner_image' => $imagePath ?? $imageOldPath,
                    'banner_image_mobile' => $imagePathMobile ?? $imageOldPathMobile,
                    'province_trip_id' => $value,
                    'trip_planner_id' => json_encode(array_values($request->popular_trips[$key] ?? [])),
                    'updated_at' => now()
                ]);
            }

            /** ========== Handle Recommended japanallpass ========== **/
            OnlineFairRecommendedJapanallpass::where('online_fair_page_id', $id)->delete();
            foreach ($request->recommended_city as $key => $value) {
                $imagePath = null;
                $imagePathMobile = null;
                // เช็คว่าเป็นข้อมูลเก่ารึป่าว
                $imageOldPath = $request->existing_recommended_banner[$key] ?? null;
                $imageOldPathMobile = $request->existing_recommended_banner_mobile[$key] ?? null;

                if ($request->hasFile("recommended_banner.$key")) {
                    if (!empty($imageOldPath) && File::exists(public_path($imageOldPath))) {
                        File::delete(public_path($imageOldPath));
                    }
                    $banner = $request->file("recommended_banner.$key");
                    $filename = time() . '_' . $banner->getClientOriginalName();
                    $imageDirectory = 'images/online_fair/recommended/' . $result_encrype_folder_name;
                    $banner->move(public_path($imageDirectory), $filename);
                    $imagePath = $imageDirectory . '/' . $filename;
                }

                if ($request->hasFile("recommended_banner_mobile.$key")) {
                    if (!empty($imageOldPathMobile) && File::exists(public_path($imageOldPathMobile))) {
                        File::delete(public_path($imageOldPathMobile));
                    }
                    $banner = $request->file("recommended_banner_mobile.$key");
                    $filename = time() . '_' . $banner->getClientOriginalName();
                    $imageDirectory = 'images/online_fair/recommended/' . $result_encrype_folder_name;
                    $banner->move(public_path($imageDirectory), $filename);
                    $imagePathMobile = $imageDirectory . '/' . $filename;
                }

                OnlineFairRecommendedJapanallpass::create([
                    'online_fair_page_id' => $id,
                    'banner_image' => $imagePath ?? $imageOldPath,
                    'banner_image_mobile' => $imagePathMobile ?? $imageOldPathMobile,
                    'province_trip_id' => $value,
                    'trip_planner_id' => json_encode(array_values($request->recommended_trips[$key] ?? [])),
                    'updated_at' => now()
                ]);
            }

            OnlineFairRecommendedProducts::where('online_fair_page_id', $id)->delete();
            foreach ($request->recommended_product_name as $key => $value) {
                OnlineFairRecommendedProducts::create([
                    'online_fair_page_id' => $id,
                    'name' => $value,
                    'description' => $request->recommended_product_description[$key],
                    'products' => json_encode(array_values($request->recommended_product_products[$key] ?? [])),
                    'updated_at' => now()
                ]);
            }

            //  Stamp the one who edit as log 
            $HomeController = new HomeController();
            $auth = $HomeController->get_auth();
            $user_id = $auth->id;
            // Log the edit action
            OnlineFairEditLogs::create([
                'online_fair_page_id' => $id,
                'updated_by' => $user_id,
                'created_at' => now()
            ]);

            // Commit transaction
            DB::commit();

            return redirect()->back()->with('success', 'Online Fair updated successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error during Online Fair update', ['error' => $e->getMessage()]);

            return redirect()->back()->withErrors(['error' => 'Failed to update Online Fair. ' . $e->getMessage()]);
        }
    }

    public function delete_online_fair(Request $request)
    {
        try {
            // Start database transaction
            DB::beginTransaction();

            $banners = OnlineFairRecommendedJapanallpassHeader::where('online_fair_page_id', $request->id)->get();
            foreach ($banners as $banner) {
                // Get the image path
                $imagePath = public_path($banner->banner_image);
                if (File::exists($imagePath)) {
                    File::delete($imagePath);
                    Log::info('Deleted banner image:', ['path' => $imagePath]);
                } else {
                    Log::warning('Image not found:', ['path' => $imagePath]);
                }
            }
            OnlineFairRecommendedJapanallpassHeader::where('online_fair_page_id', $request->id)->delete();

            $OnlineFairPopularCities = OnlineFairPopularCities::where('online_fair_page_id', $request->id)->get();
            foreach ($OnlineFairPopularCities as $banner) {
                // Get the image path
                $imagePath = public_path($banner->banner_image);
                if (File::exists($imagePath)) {
                    File::delete($imagePath);
                    Log::info('Deleted banner image:', ['path' => $imagePath]);
                } else {
                    Log::warning('Image not found:', ['path' => $imagePath]);
                }
            }
            OnlineFairPopularCities::where('online_fair_page_id', $request->id)->delete();

            $OnlineFairRecommendedJapanallpass = OnlineFairRecommendedJapanallpass::where('online_fair_page_id', $request->id)->get();
            foreach ($OnlineFairRecommendedJapanallpass as $banner) {
                // Get the image path
                $imagePath = public_path($banner->banner_image);
                if (File::exists($imagePath)) {
                    File::delete($imagePath);
                    Log::info('Deleted banner image:', ['path' => $imagePath]);
                } else {
                    Log::warning('Image not found:', ['path' => $imagePath]);
                }
            }
            OnlineFairRecommendedJapanallpass::where('online_fair_page_id', $request->id)->delete();
            OnlineFairRecommendedProducts::where('online_fair_page_id', $request->id)->delete();
            OnlineFairEditLogs::where('online_fair_page_id', $request->id)->delete();
            OnlineFairPage::where('online_fair_page_id', $request->id)->delete();
            OnlineFairCoupons::where('online_fair_page_id', $request->id)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Banners deleted successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollback();

            // Log the error
            Log::error('Error deleting banners', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete banners.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
