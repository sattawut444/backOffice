<?php

namespace App\Http\Controllers;

use App\Models\Rewards;
use App\Models\RewardsImg;
use App\Models\EkiLocation;
use App\Models\EkiLocationImages;
use App\Models\EkiStampImages;
use App\Models\EkiStampVerification;
use App\Models\UsersRanking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;


// Log::info('ID: ' . $request->id); // สมมุติว่ามีฟิลด์ชื่อ id เข้ามาใน request
class RewardsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function rewards_dashboard(Request $request)
    {
        $search = $request->search;

        $rewards = Rewards::orderby('created_at', 'ASC');
        if ($search != null) {
            $rewards->where('name', 'like', '%' . $search . '%');
        }
        $user = Auth::user();
        
        $rewards = $rewards->paginate(10);
        return view('rewards.dashboard' , compact('search','rewards','user'));
    }
// ฟังก์ชั้นหน้า ตรง ADD
    public function rewards_add(Request $request)
    {
        $rewards = Rewards::all();

        return view('rewards.add', compact('rewards'));
    }

     public function post_rewards_add(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|',
            'redeem_points' => 'required|numeric|min:0',
            
        ]);

        // ส่งคำขอ HTTP เพื่อสร้าง slug
            $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
                'product_name' => $request->name,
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
            
            $rewards_params = $slug;
            $coverimg = $request->file('coverimg');
            $description_name = $request->description_text;
            $product_conditions = $request->product_conditions;
             $userId = auth()->id();

        try {
            \DB::beginTransaction();

            // สร้างข้อมูลของ ProductsGroupPrice
            $rewards= Rewards::create([
                'name' => $request->name,
                'redeem_points' => $request->redeem_points,
                'rewards_params' => $slug, // ใช้ $slug โดยตรง เพราะเป็น string
                'description_name' => $description_name,
                'description_name_title' => $request->input('description_name_title'),
                'product_conditions' => $product_conditions,
                'product_conditions_title' => $request->input('product_conditions_title'),
                'status_admin' => 0,
                'status_dev' => 0,
                'user_id_created' => $userId,

            ]);

            if ($request->hasFile('coverimg')) {
                foreach ($coverimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/coverimg', 'public');
                        $imagePath = str_replace('img/coverimg/', '/storage/img/coverimg/', $imagePath);
                        $rewards_img = new RewardsImg();
                        $rewards_img->rewards_id = $rewards->rewards_id;
                        $rewards_img->url_img = $imagePath;
                        $rewards_img->save();
                    }
                }
            }
            
            \DB::commit();
            return response()->json(['success' => true, 'message' => 'Successfully added product group price']);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error($e->getMessage());
            return response()->json(['success' => false, 'message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function rewards_edit($id)
    {
        $rewards = rewards::findOrFail($id);
        // ดึงข้อมูลสินค้าและ tags ที่เกี่ยวข้อง
        $rewards_img = RewardsImg::where('rewards_id', $id)->get();
       
        // ส่งตัวแปรไปยัง view
        return view('rewards.edit', compact(
            'rewards',
            'rewards_img'
        ));
    }

    public function post_rewards_edit(Request $request)

    {
        $userId = auth()->id();

        // ส่งคำขอไปที่ API เพื่อสร้าง slug
        $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
            'product_name' => $request->name,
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
            'name' => 'required|string|max:255',
        ]);

        $rewards_id = $request->input('rewards_id');
        $rewards = Rewards::find($rewards_id);

        if (!$rewards) {
            return response()->json(['message' => 'Rewards not found'], 404);
        }


        try {
            $deletedCoverImageIds = $request->input('deletedCoverImageIds');
            $coverimg = $request->file('coverimg');
            // อัปเดตข้อมูลหลัก
            $rewards->update([
                'name' => $request->name,
                'rewards_params' => $slug,
                'description_name' => $request->description_text,
                'product_conditions' => $request->product_conditions,
                'description_name_title' => $request->input('description_name_title'),
                'product_conditions_title' => $request->input('product_conditions_title'),
                'user_id_updated' =>  $userId
            ]);

            if ($request->hasFile('coverimg')) {
                foreach ($coverimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/coverimg', 'public');
                        $imagePath = str_replace('img/coverimg/', '/storage/img/coverimg/', $imagePath);
                        $rewards_img = new RewardsImg();
                        $rewards_img->rewards_id = $rewards->rewards_id;
                        $rewards_img->url_img = $imagePath;
                        $rewards_img->save();
                    }
                }
            }

            if ($deletedCoverImageIds) {
                foreach ($deletedCoverImageIds as $key => $name) {
                    $rewards_img = RewardsImg::find($name);
                    $imagePath = str_replace('/storage/img/coverimg/', 'img/coverimg/', $rewards_img->url_img);
                    if (Storage::disk('public')->exists($imagePath)) {
                        Storage::disk('public')->delete($imagePath);
                    }
                    $rewards_img->delete();
                }
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }

    public function delete_rewards($id)
    {
        try {
            // ค้นหาประเภทสินค้าตาม ID
            $rewards = Rewards::findOrFail($id);

            RewardsImg::where('rewards_id', $id)->delete();

            $rewards->delete();

            return response()->json(['message' => 'ลบข้อมูลสำเร็จ'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'เกิดข้อผิดพลาดในการลบข้อมูล', 'error' => $e->getMessage()], 500);
        }
    }

    public function post_update_status_admin(Request $request)
    {
        $rewardsId = $request->rewardsId;
        $status = $request->status;
        $status_rewards = 0;

        if ($status == "Online") {
            $status_rewards = 1;
        }

        $update = Rewards::find($rewardsId);
        $update->status_admin = $status_rewards;
        $update->save();

        return response()->json(['message' => 'Form submitted successfully']);
    }
    // public function post_update_package_status(Request $request)
    // {
    //     $package_productId = $request->package_productId;
    //     $status = $request->status;
    //     $status_package_product = 0;

    //     if ($status == "Online") {
    //         $status_package_product = 1;
    //     }

    //     $update = PackageProduct::find($package_productId);
    //     $update->status = $status_package_product;
    //     $update->save();

    //     return response()->json(['message' => 'Form submitted successfully']);
    // }

    public function post_update_status_dev(Request $request)
    {
        $rewardsId = $request->rewardsId;
        $status = $request->status;
        $status_rewards = 0;

        if ($status == "Online") {
            $status_rewards = 1;
        }

        $update = Rewards::find($rewardsId);
        $update->status_dev = $status_rewards;
        $update->save();

        return response()->json(['message' => 'Form submitted successfully']);
    }

    public function post_status_pic(Request $request)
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
            $rewards_img = RewardsImg::find($selectedImageId);

            $updateStatus = RewardsImg::where('rewards_id', $rewards_img->rewards_id)->update(['status_pic' => 0]);

            $rewards_img->status_pic = 1;
            $rewards_img->save();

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
    
    public function eki_dashboard(Request $request)
    {
        $search = $request->search;

        $eki = EkiLocation::orderby('created_at', 'ASC');
        if ($search != null) {
            $eki->where('name', 'like', '%' . $search . '%');
        }
        $user = Auth::user();
        
        $eki = $eki ->paginate(10);
        return view('eki.dashboard' , compact('search','eki','user'));
    }

    public function eki_add(Request $request)
    {
        $search = $request->search;

        $eki = EkiLocation::orderby('created_at', 'ASC');
        if ($search != null) {
            $eki->where('eki_name', 'like', '%' . $search . '%');
        }
        $user = Auth::user();
        
        $eki = $eki ->paginate(10);
        return view('eki.add' , compact('search','eki','user'));
    }

    public function post_eki_add(Request $request)
    {
        $validatedData = $request->validate([
            'eki_name' => 'required|string|max:255|',
            'eki_points' => 'required|numeric|min:0',
            
        ]);

        // ส่งคำขอ HTTP เพื่อสร้าง slug
            $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
                'product_name' => $request->eki_name,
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
            
            $eki_params = $slug;
            $coverimg = $request->file('coverimg');
            $stampimg = $request->file('stampimg');
            
             $userId = auth()->id();

        try {
            \DB::beginTransaction();

            // สร้างข้อมูลของ ProductsGroupPrice
            $eki= EkiLocation::create([
                'eki_name' => $request->eki_name,
                'eki_points' => $request->eki_points,
                'eki_category' => $request->eki_category,
                'eki_region' => $request->eki_region,
                'eki_province' => $request->eki_province,
                'eki_params' => $slug, // ใช้ $slug โดยตรง เพราะเป็น string
                'eki_latitude' => $request->eki_latitude,
                'eki_longitude' => $request->eki_longitude,
                
                'status_admin' => 0,
                'status_dev' => 0,
                'user_id_created' => $userId,

            ]);

            if ($request->hasFile('coverimg')) {
    foreach ($coverimg as $file) {
        if ($file->isValid()) {
            $imagePath = $file->store('img/coverimg', 'public');
            $publicPath = str_replace('img/coverimg/', '/storage/img/coverimg/', $imagePath);

            EkiLocationImages::create([
                'eki_id' => $eki->eki_id,
                'url_img' => $publicPath,
            ]);
        }
    }
}

if ($request->hasFile('stampimg')) {
    foreach ($stampimg as $file) {
        if ($file->isValid()) {
            $imagePath = $file->store('img/stampimg', 'public');
            $publicPath = str_replace('img/stampimg/', '/storage/img/stampimg/', $imagePath);

            EkiStampImages::create([
                'eki_id' => $eki->eki_id,
                'url_img' => $publicPath,
            ]);
        }
    }
}

            
            \DB::commit();
            return response()->json(['success' => true, 'message' => 'Successfully added product group price']);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error($e->getMessage());
            return response()->json(['success' => false, 'message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }


    public function post_eki_edit(Request $request)

    {
        $userId = auth()->id();

        // ส่งคำขอไปที่ API เพื่อสร้าง slug
        $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
            'product_name' => $request->eki_name,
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
            'eki_name' => 'required|string|max:255',
        ]);

        $eki_id = $request->input('eki_id');
        $eki = EkiLocation::find($eki_id);

        if (!$eki) {
            return response()->json(['message' => 'Eki Name not found'], 404);
        }


        try {
            $deletedCoverImageIds = $request->input('deletedCoverImageIds');
            $coverimg = $request->file('coverimg');
            // อัปเดตข้อมูลหลัก
            $eki->update([
                'eki_name' => $request->eki_name,
                'eki_points' => $request->eki_points,
                'eki_category' => $request->eki_category,
                'eki_params' => $slug,
                
                'user_id_updated' =>  $userId
            ]);

            if ($request->hasFile('coverimg')) {
                foreach ($coverimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/coverimg', 'public');
                        $imagePath = str_replace('img/coverimg/', '/storage/img/coverimg/', $imagePath);
                        $eki_img = new EkiImg();
                        $eki_img->eki_id = $eki->eki_id;
                        $eki_img->url_img = $imagePath;
                        $eki_img->save();
                    }
                }
            }

            if ($deletedCoverImageIds) {
                foreach ($deletedCoverImageIds as $key => $name) {
                    $eki_img = EkiImg::find($name);
                    $imagePath = str_replace('/storage/img/coverimg/', 'img/coverimg/', $eki_img->url_img);
                    if (Storage::disk('public')->exists($imagePath)) {
                        Storage::disk('public')->delete($imagePath);
                    }
                    $eki_img->delete();
                }
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }

    public function eki_edit($id)
    {
        $eki = EkiLocation::findOrFail($id);
        // ดึงข้อมูลสินค้าและ tags ที่เกี่ยวข้อง
        $eki_img = EkiLocationImages::where('eki_id', $id)->get();
       
        // ส่งตัวแปรไปยัง view
        return view('eki.edit', compact(
            'eki',
            'eki_img'
        ));
    }

    public function delete_eki($id)
    {
        try {
            // ค้นหาประเภทสินค้าตาม ID
            $rewards = Rewards::findOrFail($id);

            RewardsImg::where('rewards_id', $id)->delete();

            $rewards->delete();

            return response()->json(['message' => 'ลบข้อมูลสำเร็จ'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'เกิดข้อผิดพลาดในการลบข้อมูล', 'error' => $e->getMessage()], 500);
        }
    }

    public function stamp_check_dashboard(Request $request)
    {
        $search = $request->search;

        $eki_stamp_verification= EkiStampVerification::orderby('created_at', 'ASC');
        if ($search != null) {
            $eki_stamp_verification->where('name', 'like', '%' . $search . '%');
        }
        $user = Auth::user();
        
        $eki_stamp_verification = $eki_stamp_verification ->paginate(10);
        return view('eki.stamp_check_dashboard' , compact('search','eki_stamp_verification','user'));
    }
    public function stamp_check_edit($id ,Request $request)
    {
        $search = $request->search;

        $eki_stamp_verification= EkiStampVerification::findOrFail($id);
        
        $user = Auth::user();
        

        return view('eki.stamp_check_edit' , compact('search','eki_stamp_verification','user'));
    }

    public function users_ranking_dashboard(Request $request)
    {
        $search = $request->search;

        $users_ranking= UsersRanking::orderby('created_at', 'ASC');
        if ($search != null) {
            $users_ranking->where('name', 'like', '%' . $search . '%');
        }
        $user = Auth::user();
        
        $users_ranking = $users_ranking ->paginate(10);
        return view('ranking.dashboard' , compact('search','users_ranking','user'));
    }

    public function users_ranking_add (Request $request)
    {
        $ranking = UsersRanking::all();

        // ส่งตัวแปรไปยัง view
        return view('ranking.add', compact(
            'ranking'
        ));
    }

    public function post_ranking_add(Request $request)
    {
        $validatedData = $request->validate([
            'ranking_name' => 'required|string|max:255|',
            'ranking_scores' => 'required|numeric|min:0',
            
        ]);

        // ส่งคำขอ HTTP เพื่อสร้าง slug
            $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
                'product_name' => $request->ranking_name,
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
            
            $ranking_params = $slug;
            $coverimg = $request->file('coverimg');
            
             $userId = auth()->id();

        try {
            \DB::beginTransaction();

            // สร้างข้อมูลของ ProductsGroupPrice
            $ranking= UsersRanking::create([
                'ranking_name' => $request->ranking_name,
                'ranking_scores' => $request->ranking_scores,
                'ranking_params' => $slug, // ใช้ $slug โดยตรง เพราะเป็น string

                // 'status_admin' => 0,
                // 'status_dev' => 0,
                'user_id_created' => $userId,

            ]);

            if ($request->hasFile('coverimg')) {
                foreach ($coverimg as $file) {
                    if ($file->isValid()) {
                        $imagePath = $file->store('img/coverimg', 'public');
                        $imagePath = str_replace('img/coverimg/', '/storage/img/coverimg/', $imagePath);
                        $eki_img = new EkiImg();
                        $eki_img->eki_id = $ranking->ranking_id;
                        $eki_img->url_img = $imagePath;
                        $eki_img->save();
                    }
                }
            }
            
            \DB::commit();
            return response()->json(['success' => true, 'message' => 'Successfully added product group price']);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error($e->getMessage());
            return response()->json(['success' => false, 'message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

     public function ranking_edit($id)
    {
        $ranking = UsersRanking::findOrFail($id);
        // ดึงข้อมูลสินค้าและ tags ที่เกี่ยวข้อง
        // $ranking_img = EkiImg::where('ranking_id', $id)->get();
       
        // ส่งตัวแปรไปยัง view
        return view('ranking.edit', compact(
            'ranking',
            // 'ranking_img'
        ));
    }

    public function post_ranking_edit(Request $request)

    {
        $userId = auth()->id();

        // ส่งคำขอไปที่ API เพื่อสร้าง slug
        $response = Http::post('https://api.japanallpass.com/api/products/get_slug', [
            'product_name' => $request->ranking_name,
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
            'ranking_name' => 'required|string|max:255',
            'ranking_scores' => 'required|numeric|min:0',

        ]);

        $ranking_id = $request->input('ranking_id');
        $ranking = UsersRanking::find($ranking_id);

        if (!$ranking) {
            return response()->json(['message' => 'ranking Name not found'], 404);
        }


        try {
            
            // อัปเดตข้อมูลหลัก
            $ranking->update([
                'ranking_name' => $request->ranking_name,
                'ranking_scores' => $request->ranking_scores,

                'ranking_params' => $slug,
                
                'user_id_updated' =>  $userId
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred while processing the form.', 'error' => $e->getMessage()], 500);
        }
    }
}
