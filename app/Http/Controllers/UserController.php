<?php

namespace App\Http\Controllers;

use App\Models\RoleModel;
use App\Models\Order;
use App\Models\OrderTraveler;
use App\Models\User;
use App\Models\UsersApplications;
use App\Models\UsersApplicationsTransfers;
use App\Models\UsersCompany;
use App\Models\TripPlanner;
use App\Models\TripPlannerList;
use App\Models\TripPlannerListDetail;
use App\Models\TripPlannerProduct;
use App\Models\RatePoint;
use App\Models\RecordPoint;
use App\Models\Withdrawals;
use App\Models\Hotel;
use App\Models\HotelType;
use App\Models\HotelUser;
use App\Models\HotelUserType;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

// use Log;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function userdashboard()
    {
        $user_list = User::orderBy('id', 'desc')->paginate(10);


        // dd($user_list);
        return view('user.dashboard', compact('user_list'));
    }

    public function adduser()
    {
        $role = RoleModel::all();

        // dd($role);
        return view('user.adduser', compact('role'));
    }

    public function post_adduser(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'username' => 'required|unique:users,username',
                'email' => 'required|unique:users,email',

            ], [
                'username.unique' => 'username นี้มีอยู่ในระบบเเล้ว',
                'email.unique' => 'email นี้มีอยู่ในระบบเเล้ว',
            ]);


            $user = User::create([
                'username' => $request->username,
                'firstname' => $request->firstname,
                'lastname' => $request->lastname,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'type' => $request->role,
                'bio' => $request->bio,
                'facebook_name' => $request->facebook_name,
                'facebook_link' => $request->facebook_link,
                'x_name' => $request->x_name,
                'x_link' => $request->x_link,
                'youtube_name' => $request->youtube_name,
                'youtube_link' => $request->youtube_link,
                'instagram_name' => $request->instagram_name,
                'instagram_link' => $request->instagram_link,
                'line_name' => $request->line_name,
                'line_link' => $request->line_link,
                'tiktok_name' => $request->tiktok_name,
                'tiktok_link' => $request->tiktok_link,
            ]);
            
            $api = new ApiController();
            $result_encrype_folder_name = $api->mod_dri($user->id);

            if ($request->hasFile('profile_image')) {
                $file = $request->file('profile_image');

                if ($file->isValid()) {
                    $filename = time() . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
                    $imageDirectory = public_path('images/profile/' . $result_encrype_folder_name);
                    if (!file_exists($imageDirectory)) {
                        mkdir($imageDirectory, 0777, true);
                    }
                    $file->move($imageDirectory, $filename);
                    $user->profile_image = 'images/profile/' . $result_encrype_folder_name . '/' . $filename;
                    $user->save();
                }
            }

            return response()->json(['message' => 'Form submitted successfully']);

        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Failed to create user.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function delete_user($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
    
        // ✅ Check if the user has a profile image and delete the file
        if ($user->profile_image && file_exists(public_path($user->profile_image))) {
            unlink(public_path($user->profile_image)); // Delete the image file
        }
        
        $user->delete();


        //  Stamp the one who edit as log 
        $HomeController = new HomeController();
        $auth = $HomeController->get_auth();
        $user_id = $auth->id;
        // Log the edit action
        if($user_id == $id){
             return redirect()->route('login');
        }else{
            return response()->json(['message' => __('Delete_successfully')], 200);
        }
    }

    public function edituser($id)
    {
        $user = User::find($id);
        $role = RoleModel::all();

        // dd($user);
        return view('user.edituser', compact('role', 'user', 'id'));
    }

    public function put_updateuser(Request $request)
    {
        $user = User::find($request->iduser);
        $user->firstname = $request->firstname;
        $user->lastname = $request->lastname;
        $user->type = $request->role;

        $user->bio =  $request->bio;
        $user->facebook_name = $request->facebook_name;
        $user->facebook_link = $request->facebook_link;
        $user->x_name = $request->x_name;
        $user->x_link = $request->x_link;
        $user->youtube_name = $request->youtube_name;
        $user->youtube_link = $request->youtube_link;
        $user->instagram_name = $request->instagram_name;
        $user->instagram_link = $request->instagram_link;
        $user->line_name = $request->line_name;
        $user->line_link = $request->line_link;
        $user->tiktok_name = $request->tiktok_name;
        $user->tiktok_link = $request->tiktok_link;

        $api = new ApiController();
        $result_encrype_folder_name = $api->mod_dri($user->id);
        // Handle profile image update if a new one is uploaded
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            if ($file->isValid()) {
                // Generate a unique file name
                $filename = time() . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
                $imageDirectory = 'images/profile/' . $result_encrype_folder_name . '/';
                if (!file_exists(public_path($imageDirectory))) {
                    mkdir(public_path($imageDirectory), 0777, true);
                }
                $file->move(public_path($imageDirectory), $filename);
                $imagePath = $imageDirectory . $filename;
                if ($user->profile_image && file_exists(public_path($user->profile_image))) {
                    unlink(public_path($user->profile_image)); // Delete old image
                }
                $user->profile_image = $imagePath;
            }
        }

        $user->save();

        return response()->json(['message' => 'Form submitted successfully']);
    }

    public function role_dashboard(Request $request)
    {
        $role = RoleModel::paginate(10);
        return view('user.role.dashboard', compact('role'));
    }

    public function role_custom(Request $request)
    {
        $data = [];
        $status = $request->status;

        if (empty($status)) {
            return redirect()->route('role_dashboard');
        }

        if ($status == "add") {
            $data = array(
                'role_id' => '',
                'name' => '',
                'status' => $request->status,
                'route' => 'post_addrole'
            );
        }

        if ($status == "edit") {
            $role = RoleModel::find($request->role_id);

            $data = array(
                'role_id' => $request->role_id,
                'name' => $role->name,
                'status' => $request->status,
                'route' => 'post_editrole'
            );
        }


        return view('user.role.rolecustom', compact('data'));
    }

    public function post_addrole(Request $request)
    {
        $validatedData = $request->validate([
            'role_name' => 'required|string|max:255|unique:role,name',
        ]);

        try {
            $insert = new RoleModel();
            $insert->name = $request->role_name;
            $insert->save();

            // Return a success response
            return response()->json(['message' => 'Attribute added successfully']);
        } catch (\Exception $e) {
            // Return an error response with the exception message
            return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
        }
    }

    public function update_rolestatus(Request $request)
    {
        $role_id = $request->role_id;
        $status = $request->status;

        try {
            $update = RoleModel::find($role_id);
            $update->status = $status;
            $update->save();

            // Return a success response with a redirect
            return redirect()->route('role_dashboard')->with('success', 'Attribute added successfully');
        } catch (\Exception $e) {
            // Return an error response with the exception message
            return redirect()->route('role_dashboard')->with('error', __('An error occurred: ') . $e->getMessage());
        }
    }

    public function post_editrole(Request $request)
    {
        $validatedData = $request->validate([
            'role_id' => 'required', // Ensure province_trip_id exists
            'role_name' => 'required|string|max:255|unique:role,name,' . $request->role_id . ',role_id',
        ]);

        try {
            $update = RoleModel::find($request->role_id);
            $update->name = $request->role_name;
            $update->save();

            // Return a success response
            return response()->json(['message' => 'successfully updated']);
        } catch (\Exception $e) {
            // Return an error response with the exception message
            return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
        }
    }
    public function users_view_dashboard()
{
    // ดึงข้อมูล users_applications และแบ่งหน้า
    $users_applications = UsersApplications::orderBy('created_at', 'desc')->paginate(10);

    // ส่งข้อมูลไปยัง view
    return view('users_view.dashboard', compact('users_applications'));
}


    public function users_view_users_order($id)
    {
        // ดึงข้อมูลจาก users_applications โดยกรองตาม $id
        $users_applications = UsersApplications::where('users_applications.users_applications_id', $id)
            ->join('order', 'users_applications.users_applications_id', '=', 'order.users_applications_id')
            ->select('users_applications.*', 'order.number_order', 'order.order_id') // เลือกฟิลด์ที่ต้องการ
            ->paginate(10);

        return view('users_view.users_order', compact('id', 'users_applications'));
    }

    public function users_view_orderlist($id)
    {
        $order = Order::find($id);
        $order_traveler = OrderTraveler::where('order_id', $id);
        $order_traveler = $order_traveler->join('products', 'order_traveler.products_id', '=', 'products.products_id');

        $order_traveler = $order_traveler->paginate(10);

        return view('users_view.orderlist', compact('id', 'order', 'order_traveler'));
    }

    public function users_view_recordpoint($id)
    {
        $record_point = RecordPoint::where('user_id', $id)->paginate(10);
        return view('users_view.recordpoint', compact('id', 'record_point'));
    }



    public function users_company_dashboard()
    {
        $count = UsersCompany::count();
        $users_company = UsersCompany::query();
        $users_company = $users_company->paginate(10);

        return view('users_company.dashboard', compact('users_company'));
    }

    public function users_company_add()
    {
        // $users_company = UsersCompany::query();

        return view('users_company.add');
    }

    public function post_users_company_add(Request $request)
    {
        try {
            // Validate ข้อมูลก่อนบันทึก
            $request->validate([
                'users_company_company_name' => 'required',
                'users_company_firstname' => 'required',
                'users_company_lastname' => 'required',
                'users_company_phone' => 'required',
                'users_company_email' => 'required|email',
                'users_company_password' => 'required|min:6',
            ]);

            // ทำการ Hash รหัสผ่านก่อนส่งไปยัง API และบันทึกลงในฐานข้อมูล
            $hashedPassword = $request->users_company_password;

            // ส่งรหัสผ่านที่แฮชไปยัง API
            $response = Http::post('https://api.japanallpass.com/api/customer/get_password', [
                'password' => $hashedPassword
            ]);

            // ตรวจสอบสถานะของการตอบกลับจาก API
            if ($response->successful()) {
                $responseData = $response->json();
                $encryptPassword = $responseData['encryptPassword'] ?? null;
                // สร้าง record ใหม่ในตาราง users_company
                $users_company = new UsersCompany();
                $users_company->username = $request->users_company_username;
                $users_company->company_name = $request->users_company_company_name;
                $users_company->firstname = $request->users_company_firstname;
                $users_company->lastname = $request->users_company_lastname;
                $users_company->phone = $request->users_company_phone;
                $users_company->email = $request->users_company_email;
                $users_company->password = $encryptPassword; // บันทึกรหัสผ่านที่แฮชลงในฐานข้อมูล
                $users_company->save();

                // Return ข้อมูลที่ได้รับจาก API
                return response()->json($response->json());
            } else {
                // จัดการกรณีที่คำขอล้มเหลว
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Request to API failed',
                ], $response->status());
            }

        } catch (\Exception $e) {
            return response()->json(['message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()], 500);
        }
    }



    public function users_company_edit($id)
    {
        // ดึงข้อมูลผู้ประกอบการที่ต้องการแก้ไข
        $users_company = UsersCompany::findOrFail($id); // ใช้ $id แทนการใช้ $request->id

        return view('users_company.edit', compact('users_company'));
    }

    public function update_users_company(Request $request)
    {
        try {
            // ตรวจสอบข้อมูลที่จำเป็น
            $request->validate([
                // 'users_company_username' => 'required',
                'users_company_company_name' => 'required',
                'users_company_firstname' => 'required',
                'users_company_lastname' => 'required',
                'users_company_phone' => 'required',
                'users_company_email' => 'required|email',
            ]);

            // ค้นหาผู้ประกอบการที่ต้องการอัปเดต
            // $users_company = UsersCompany::find($request->users_company_id);
            $users_company = UsersCompany::find($request->users_company_id);

            if (!$users_company) {
                return response()->json(['message' => 'ไม่พบข้อมูลที่ต้องการอัปเดต'], 404);
            }

            // อัปเดตข้อมูล
            // $users_company->username = $request->users_company_username;
            // $users_company->company_name = "company";
            $users_company->company_name = $request->users_company_company_name;
            $users_company->firstname = $request->users_company_firstname;
            $users_company->lastname = $request->users_company_lastname;
            $users_company->phone = $request->users_company_phone;
            $users_company->email = $request->users_company_email;

            // ตรวจสอบว่ามีการเปลี่ยนรหัสผ่านหรือไม่
            // if ($request->filled('users_company_password')) {
            //     $request->validate([
            //         'users_company_password' => 'required|min:6|confirmed',
            //     ]);
            //     $users_company->password = Hash::make($request->users_company_password);
            // }

            // บันทึกการอัปเดต
            $users_company->save();

            return response()->json(['message' => 'อัปเดตข้อมูลสำเร็จ'], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()], 500);
        }
    }
    public function deleteusers_company($id)
    {
        try {
            $users_company = UsersCompany::where('users_company_id', $id)->first();
            if (!$users_company) {
                return response()->json(['message' => __('Not_found')], 404);
            }

            $users_company->delete();

            return response()->json(['message' => __('Delete_successfully')], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
        }
    }
    public function users_trip_dashboard(Request $request)
    {
        // นับจำนวนรายการในตาราง trip_planner
        $count = TripPlanner::count();

        // ดึงข้อมูลจากตาราง trip_planner และรวมข้อมูลจากตาราง trip_planner_product โดยใช้ join
        $users_trip = TripPlanner::query()
            ->join('trip_planner_product', 'trip_planner.trip_planner_id', '=', 'trip_planner_product.trip_planner_product_id')
            ->select('trip_planner.*', 'trip_planner_product.products_id') // เลือกฟิลด์ที่ต้องการ
            ->orderBy('trip_planner_product.products_id', 'asc') // จัดเรียงตาม trip_planner_product_id
            ->paginate(10);

        return view('users_trip.dashboard', compact('users_trip'));
    }

    public function users_trip_list($id, Request $request)
    {

        $users_trip_list = TripPlannerList::where('trip_planner_id', $id)->paginate(10);

        return view('users_trip.list', compact('users_trip_list'));
    }

    public function users_trip_list_detail($id, Request $request)
    {
        // ค้นหา TripPlannerListDetail โดยใช้ trip_planner_list_detail_id ซึ่งตรงกับ $id ที่ส่งมา
        $users_trip_list_detail = TripPlannerListDetail::where('trip_planner_list_id', $id)->paginate(10);

        // ส่งข้อมูลไปยังวิว
        return view('users_trip.list_detail', compact('users_trip_list_detail'));
    }

    public function users_trip_product($id, Request $request)
    {

        $users_trip_product = TripPlannerProduct::where('trip_planner_id', $id)->paginate(10);

        // ส่งข้อมูลไปยังวิว
        return view('users_trip.product', compact('users_trip_product'));
    }

    public function rate_point_dashboard(Request $request)
    {
        $count = RatePoint::count();
        $rate_point = RatePoint::query();
        $rate_point = $rate_point->paginate(10);
        return view('user.rate_point.dashboard', compact('rate_point'));
    }
    public function rate_point_edit($id)
    {
        $rate_point = RatePoint::findOrFail($id); // ใช้ $id แทนการใช้ $request->id
        return view('user.rate_point.edit', compact('rate_point'));
    }
    public function update_rate_point(Request $request)
    {
        try {
            // ตรวจสอบข้อมูลที่จำเป็น
            $request->validate([
                'rate_point_rate_price' => 'required',
                'rate_point_mini_withdrawal' => 'required',
                'rate_point_max_withdrawal' => 'required',
                'rate_point_rate_to_baht' => 'required',
            ]);

            // ค้นหาข้อมูล rate_point ที่ต้องการอัปเดต
            $rate_point = RatePoint::find($request->rate_point_id);

            if (!$rate_point) {
                return response()->json(['message' => 'ไม่พบข้อมูล rate point ที่ต้องการอัปเดต'], 404);
            }

            // อัปเดตข้อมูล rate price
            $rate_point->rate_price = $request->rate_point_rate_price;
            $rate_point->mini_withdrawal = $request->rate_point_mini_withdrawal;
            $rate_point->max_withdrawal = $request->rate_point_max_withdrawal;
            $rate_point->rate_to_baht = $request->rate_point_rate_to_baht;

            // บันทึกการอัปเดต
            $rate_point->save();

            return response()->json(['message' => 'อัปเดตข้อมูลสำเร็จ'], 200);

        } catch (\Exception $e) {
            return response()->json(['message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()], 500);
        }
    }


    public function record_point_dashboard(Request $request)
    {
        $count = RecordPoint::count();
        $record_point = RecordPoint::query();
        $record_point = $record_point->paginate(10);
        return view('user.record_point.dashboard', compact('record_point'));
    }

    public function withdrawals_dashboard(Request $request)
    {
        $search = $request->search; // ค่าค้นหาจาก form
        $source = $request->source; // ค่าการกรองสถานะจาก form

        // Query เริ่มต้นสำหรับดึงข้อมูล withdrawals
        $query = Withdrawals::query()
            ->join('users_applications_transfers', 'withdrawals.users_applications_transfers_id', '=', 'users_applications_transfers.users_applications_transfers_id')
            ->select('withdrawals.*', 'users_applications_transfers.account_number', 'users_applications_transfers.bank_name');

        // ตรวจสอบว่ามีการค้นหาหรือไม่
        if ($search) {
            $query->where('withdrawals.number_withdrawals', 'like', '%' . $search . '%'); // ระบุ alias ของตาราง
        }

        // ตรวจสอบสถานะที่ต้องการกรอง
        if ($source) {
            $query->where('withdrawals.status', $source); // ระบุ alias ของตาราง
        }

        // ค้นหาหมายเลขถอนล่าสุด
        $latestWithdrawalsQuery = Withdrawals::query()
            ->select('number_withdrawals', DB::raw('MAX(created_at) as latest_date'))
            ->groupBy('number_withdrawals');

        // เชื่อมโยงกับการค้นหาเริ่มต้น
        $query->joinSub($latestWithdrawalsQuery, 'latest_withdrawals', function ($join) {
            $join->on('withdrawals.number_withdrawals', '=', 'latest_withdrawals.number_withdrawals')
                ->on('withdrawals.created_at', '=', 'latest_withdrawals.latest_date');
        });

        // นับจำนวนรายการทั้งหมดหลังการกรองและค้นหา
        $countwithdrawals = $query->count();

        // ดึงข้อมูล rate_to_baht จากตาราง rate_point (หรือค่าคงที่)
        $rate_to_baht = DB::table('rate_point')->value('rate_to_baht'); // หรือใช้ค่าคงที่หากไม่มีตาราง

        // ดึงข้อมูลที่มีการกรองและค้นหาแล้ว
        // ใช้ orderBy('withdrawals_id', 'asc') เพื่อให้ได้หมายเลขการถอนล่าสุดที่เรียงลำดับตาม withdrawals_id
        $withdrawals = $query->orderBy('withdrawals.withdrawals_id', 'asc')->paginate(20);

        // ส่งข้อมูลไปยัง view
        return view('user.withdrawals.dashboard', compact('withdrawals', 'search', 'source', 'countwithdrawals', 'rate_to_baht'));
    }


    public function withdrawals_edit($id, Request $request)
    {
        $withdrawals = Withdrawals::find($id);
        return view('user.withdrawals.edit', compact('id', 'withdrawals'));
    }

    // public function update_withdrawals(Request $request)
    // {
    //     // Validate the request data
    //     $validatedData = $request->validate([
    //         'withdrawals_id' => 'required|exists:withdrawals,withdrawals_id', // ตรวจสอบว่ามี withdrawals_id อยู่ในฐานข้อมูล
    //         'status' => 'required|in:completed,pending,failed', // ตรวจสอบค่า status ว่าตรงกับ 1, 2 หรือ 3
    //     ]);

    //     try {
    //         // ค้นหารายการ withdrawals ที่ต้องการอัปเดต
    //         $withdrawals = Withdrawals::find($request->withdrawals_id);

    //         // อัปเดต status
    //         $withdrawals->status = $request->status;

    //         // บันทึกการเปลี่ยนแปลง
    //         $withdrawals->save();

    //         // ส่งข้อความสำเร็จ
    //         return response()->json(['message' => 'Withdrawals successfully updated'], 200);
    //     } catch (\Exception $e) {
    //         // ส่งข้อความแสดงข้อผิดพลาด
    //         return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
    //     }
    // }

    public function storeWithdrawals(Request $request)
    {
        // ตรวจสอบข้อมูลที่ส่งเข้ามา โดยไม่ต้องตรวจสอบ withdrawals_id
        $validatedData = $request->validate([
            'user_id' => 'required|integer',
            'users_applications_transfers_id' => 'nullable|integer',
            'number_withdrawals' => 'nullable|string|max:255',
            'amount' => 'nullable|integer',
            'status' => 'required|in:pending,completed,failed',
            'withdrawal_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        try {
            // ตรวจสอบว่ามีรายการไหนที่มีสถานะ 'completed' อยู่แล้วหรือไม่
            $existingCompleted = Withdrawals::where('number_withdrawals', $request->number_withdrawals)
                ->where('status', 'completed')
                ->first();

            if ($existingCompleted) {
                // ถ้ามีรายการที่เป็น 'completed' แล้ว ส่งกลับข้อความแจ้งเตือน
                return response()->json([
                    'message' => 'This withdrawal has already been completed and cannot be modified.'
                ], 400);
            }

            // ตรวจสอบว่ามีรายการไหนที่มีสถานะ 'failed' อยู่แล้วหรือไม่
            $existingFailed = Withdrawals::where('number_withdrawals', $request->number_withdrawals)
                ->where('status', 'failed')
                ->first();

            if ($existingFailed && $request->status !== 'completed') {
                // ถ้ามีรายการที่เป็น 'failed' แล้ว และสถานะใหม่ไม่ใช่ 'completed' ส่งกลับข้อความแจ้งเตือน
                return response()->json([
                    'message' => 'This withdrawal has already failed and can only be changed to completed.'
                ], 400);
            }

            // สร้างรายการ withdrawals ใหม่
            $withdrawals = new Withdrawals();
            $withdrawals->user_id = $request->user_id;
            $withdrawals->users_applications_transfers_id = $request->users_applications_transfers_id;
            $withdrawals->number_withdrawals = $request->number_withdrawals;
            $withdrawals->amount = $request->amount;
            $withdrawals->status = $request->status;
            $withdrawals->withdrawal_date = $request->withdrawal_date;
            $withdrawals->note = $request->note;
            $withdrawals->created_at = now();
            $withdrawals->updated_at = now();

            // ถ้าสถานะเป็น 'failed' ทำการเพิ่ม amount ไปที่ points
            if ($request->status === 'failed') {
                // หา records ที่ตรงกับ user_id
                $userApplication = UsersApplications::where('users_applications_id', $request->user_id)->first();

                if ($userApplication) {
                    // ตรวจสอบและอัปเดต points
                    $userApplication->point = ($userApplication->point ?? 0) + ($request->amount ?? 0);
                    $userApplication->save();
                }
            }

            // บันทึกข้อมูลใหม่ลงในฐานข้อมูล
            $withdrawals->save();

            return response()->json(['message' => 'Withdrawals successfully created'], 200);
        } catch (\Exception $e) {
            // บันทึกข้อผิดพลาดลงใน log file
            Log::error('Error occurred while storing withdrawals: ' . $e->getMessage());

            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    // public function deletewithdrawals($id){
    //     try {
    //         $withdrawals = UsersCompany::where('withdrawals_id', $id)->first();
    //         if (!$withdrawals) {
    //             return response()->json(['message' => __('Not_found')], 404);
    //         }

    //         $withdrawals->delete();

    //         return response()->json(['message' => __('Delete_successfully')], 200);
    //     } catch (\Exception $e) {
    //         return response()->json(['message' => __('An error occurred'), 'error' => $e->getMessage()], 500);
    //     }
    // }


    public function sign_in_user_dashboard(Request $request)
    {
        $response = Http::get('https://api.japanallpass.com/api/session/session_all_check');

        if ($response->successful()) {
            $data = $response->json()['data'];

            // Create a paginator manually
            $perPage = 10;
            $currentPage = $request->get('page', 1);
            $offset = ($currentPage - 1) * $perPage;
            $paginatedItems = array_slice($data, $offset, $perPage);

            // Use LengthAwarePaginator
            $sessionData = new \Illuminate\Pagination\LengthAwarePaginator(
                $paginatedItems,
                count($data),
                $perPage,
                $currentPage,
                ['path' => $request->url()]
            );

            return view('user.sign_in_user_session.dashboard', ['sessionData' => $sessionData]);
        } else {
            return view('user.sign_in_user_session.dashboard')->withErrors(['apiError' => 'Unable to fetch session data from external API.']);
        }
    }
    public function hoteluserdashboard()
    {
        $user_list = HotelUser::orderBy('id', 'desc')->paginate(10);
        // dd($user_list);
        // dd($user_list);
        return view('user.hotel.dashboard', compact('user_list'));
    }
    public function addhoteluser()
    {
        $role = HotelUserType::all();

        // dd($role);
        return view('user.hotel.adduser', compact('role'));
    }
    public function post_addhoteluser(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'username' => 'required|unique:users_hotel,username',

            ], [
                'username.unique' => 'username นี้มีอยู่ในระบบเเล้ว',
            ]);
            $role = intval($request->role);
            $type_name = HotelUserType::where('id', $role)->first();
            $hotelname = $request->hotelname;
            $hotel = Hotel::create([
                'name'=> $hotelname,
                'category'=> $type_name->name,
            ]);
            $order_traveler = Hotel::where('name', $hotelname)->first();
            $password = $request->password;
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $user = HotelUser::create([
                'hotel_name'=> $request->hotelname,
                'hotel_id' => $order_traveler->id,
                'username' => $request->username,
                'firstname' => $request->firstname,
                'lastname' => $request->lastname,
                'email' => $request->email,
                'password' => $hash,
                'type' => $request->role,
            ]);
            
            $api = new ApiController();
            $result_encrype_folder_name = $api->mod_dri($user->id);

            if ($request->hasFile('profile_image')) {
                $file = $request->file('profile_image');

                if ($file->isValid()) {
                    $filename = time() . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
                    $imageDirectory = public_path('images/profile/' . $result_encrype_folder_name);
                    if (!file_exists($imageDirectory)) {
                        mkdir($imageDirectory, 0777, true);
                    }
                    $file->move($imageDirectory, $filename);
                    $user->profile_image = 'images/profile/' . $result_encrype_folder_name . '/' . $filename;
                    $user->save();
                }
            }

            return response()->json(['message' => 'Form submitted successfully']);

        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Failed to create user.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function edithoteluser($id)
    {
        $user = HotelUser::find($id);
        $role = HotelUserType::all();

        // dd($user);
        return view('user.hotel.edituser', compact('role', 'user', 'id'));
    }

    public function put_updatehoteluser(Request $request)
    {
        $user = HotelUser::find($request->iduser);
        $user->hotel_name = $request->hotelname;
        $user->firstname = $request->firstname;
        $user->lastname = $request->lastname;
        $user->type = $request->role;

        $api = new ApiController();
        $result_encrype_folder_name = $api->mod_dri($user->id);
        // Handle profile image update if a new one is uploaded
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            if ($file->isValid()) {
                // Generate a unique file name
                $filename = time() . '_' . rand(1000, 9999) . '.' . $file->getClientOriginalExtension();
                $imageDirectory = 'images/profile/' . $result_encrype_folder_name . '/';
                if (!file_exists(public_path($imageDirectory))) {
                    mkdir(public_path($imageDirectory), 0777, true);
                }
                $file->move(public_path($imageDirectory), $filename);
                $imagePath = $imageDirectory . $filename;
                if ($user->profile_image && file_exists(public_path($user->profile_image))) {
                    unlink(public_path($user->profile_image)); // Delete old image
                }
                $user->profile_image = $imagePath;
            }
        }

        $user->save();

        return response()->json(['message' => 'Form submitted successfully']);
    }

    public function delete_hoteluser($id)
    {
        $user = HotelUser::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
    
        // ✅ Check if the user has a profile image and delete the file
        if ($user->profile_image && file_exists(public_path($user->profile_image))) {
            unlink(public_path($user->profile_image)); // Delete the image file
        }
        
        $user->delete();


        //  Stamp the one who edit as log 
        $HomeController = new HomeController();
        $auth = $HomeController->get_auth();
        $user_id = $auth->id;
        // Log the edit action
        if($user_id == $id){
             return redirect()->route('login');
        }else{
            return response()->json(['message' => __('Delete_successfully')], 200);
        }
    }
}
