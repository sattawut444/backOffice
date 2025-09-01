<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStep1;
use App\Models\OrderStep2;
use App\Models\OrderTraveler;
use App\Models\OrderSendMailCountLogV2;
use App\Models\CurrencyDaily;
use App\Models\GlobalModel;
use App\Models\District;
use App\Models\Amphur;
use App\Models\Province;
use App\Models\Postcode;
use App\Models\Products;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Exports\OrdersExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use setasign\Fpdi\Fpdi;

class OrderController extends Controller
{
    public function sendVoucherNotification($order_id, $tracking_no){
        $url = "https://api.japanallpass.com/api/order/noti_tracking_order"; // API URL

        // ข้อมูลที่จะส่งใน body
        $postData = [
            "order_id" => $order_id,
            "tracking_no" => $tracking_no,
        ];

        // ตั้งค่า cURL
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json', // ระบุว่าเป็น JSON
        ]);

        // ส่งคำขอไปยัง API
        $response = curl_exec($ch);

        // ตรวจสอบข้อผิดพลาด
        if ($response === false) {
            echo "❌ cURL Error: " . curl_error($ch);
            curl_close($ch);
            return false;
        }

        // รับค่า HTTP Response Code
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // แปลง JSON Response เป็น Array
        $data = json_decode($response, true);

        // ตรวจสอบสถานะ HTTP Response
        if ($httpCode == 200) {
            echo "✅ ส่งข้อมูลสำเร็จ: ";
            print_r($data);
            return $data;
        } else {
            echo "❌ เกิดข้อผิดพลาด (HTTP Code: $httpCode): ";
            print_r($data);
            return false;
        }
    }

    public function index(Request $request)
    {
        $search = $request->input('search');

        $orderstep1 = OrderStep1::where('status_mail', 1);

        if ($search != null) {
            $orderstep1 = $orderstep1->where('no_job_order', $search);
        }


        $orderstep1 = $orderstep1->orderBy('order_step1_id', 'desc')->paginate(10);

        return view('order', compact('orderstep1'));
    }

    public function orderstep2($id, Request $request)
    {
        $search = $request->input('search');
        $no_job_order = $request->input('no_job_order');

        $orderstep2 = OrderStep2::query();
        $orderstep2 = $orderstep2->where('order_step1_id', $id);

        if ($search != null) {
            $orderstep2 = $orderstep2->where('no_job_order', $search);
        }


        $orderstep2 = $orderstep2->paginate(10);

        return view('order2', compact('orderstep2', 'no_job_order'));
    }

    public function post_order(Request $request)
    {
        $order_id_list = json_decode($request->input('order_id_list'), true);

        if ($order_id_list != null) {
            foreach ($order_id_list as $key => $name) {
                if ($name != "all") {
                    $update_orderstep_1 = OrderStep1::find($name);
                    $update_orderstep_1->status_save = 1;
                    $update_orderstep_1->save();
                }
            }
        }

        return response()->json(['order_id_list' => $order_id_list]);
    }

    public function post_order_cl(Request $request)
    {
        $id = $request->input('orderStep1Id');

        $update_orderstep_1 = OrderStep1::find($id);
        $update_orderstep_1->status_save = 0;
        $update_orderstep_1->save();

        return response()->json(['id' => $id]);
    }

    public function order_dashboard(Request $request)
    {
        $search = $request->search;
        $order = Order::where('status', 1 || 'status', 0 && 'channel_code' === 'Cash')->where('status_mail', 0);
        if (!$search == null) {
            $order = $order->where('number_order', $search);
        }
        $order = $order->orderBy('order_id', 'desc')->paginate(10);
        return view('order.dashboard', compact('order', 'search'));
    }

    public function order_dashboard_traveler($id, Request $request)
    {
        $order = Order::find($id);
        $order_traveler = OrderTraveler::where('order_id', $id);
        $order_traveler = $order_traveler->join('products', 'order_traveler.products_id', '=', 'products.products_id');

        $order_traveler =  $order_traveler->paginate(10);

        return view('order.order_dashboard_traveler', compact('id', 'order', 'order_traveler'));
    }

    public function order_dashboard_traveler_v($id, Request $request)
    {
        $order = Order::find($id);
        $order_traveler = OrderTraveler::where('order_id', $id);
        $order_traveler = $order_traveler->join('products', 'order_traveler.products_id', '=', 'products.products_id');


        $order_traveler =  $order_traveler->paginate(10);

        return view('order.order_dashboard_traveler_v', compact('id', 'order', 'order_traveler'));
    }

    public function order_dashboard_traveler_all($id, Request $request)
    {
        $order = Order::find($id);
        $order_traveler = OrderTraveler::where('order_id', $id);
        $order_traveler = $order_traveler->join('products', 'order_traveler.products_id', '=', 'products.products_id')
        ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
        ->join('list_products', function($join) {
            $join->on('products.products_id', '=', 'list_products.products_id')
                 ->on('products_plans.products_plans_id', '=', 'list_products.products_plans_id');
        })
        ->select(
            'order_traveler.*',
            'products.*',
            'products_plans.*',
            'list_products.*',
            'order_traveler.price as price' 
        );
        
        $send_mail_log = OrderSendMailCountLogV2::where('number_order', $order->number_order)->first();
        $send_mail_count = $send_mail_log ? $send_mail_log->count : 0;

        $order_traveler =  $order_traveler->paginate(10);

        return view('order.order_dashboard_traveler_all', compact('id', 'order', 'order_traveler', 'send_mail_count'));
    }

    public function order_dashboard_all(Request $request)
    {
        $search = $request->search;
        $search_Eticket = $request->status_eticket;
        $search_Voucher = $request->status_voucher;
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $status = $request->input('status_true');
        //
        $partner_name = $request->input('partner_name');
        $order = Order::query();
        $order_traveler =  OrderTraveler::query();
        $products = Products::query();
        if (!is_null($partner_name) && $partner_name !== '') {
            $products = $products->where('source', $partner_name);
        }

        // ดึง products_id จาก Products
        $product_ids = $products->pluck('products_id')->toArray();

        // หา products_id ที่มีอยู่ใน OrderTraveler แบบไม่ซ้ำ
        $valid_order_ids = OrderTraveler::select('order_id')
        ->whereIn('products_id', $product_ids)
        ->groupBy('order_id')
        ->get()
        ->pluck('order_id')
        ->unique()
        ->values()
        ->toArray();



        if(!is_null($partner_name) && $partner_name !== "" ){
            $order = $order->whereIn('order.order_id', $valid_order_ids);
            // whereIn('order_id', $valid_order_ids)->groupBy('order_id')
        }
        if (!is_null($search) && $search !== '') {
            $order = $order->where('number_order', $search);
        }
        if (!is_null($startDate) && !is_null($endDate)) {
            // กรณีที่มี startDate และ endDate
            $order->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        } elseif (!is_null($startDate) && is_null($endDate)) {
            // กรณีที่มีเฉพาะ startDate
            $order->whereDate(DB::raw('DATE(created_at)'), $startDate);
        } elseif (is_null($startDate) && !is_null($endDate)) {
            // กรณีที่มีเฉพาะ endDate
            $order->whereBetween(DB::raw('DATE(created_at)'), ["2023-01-1", $endDate]);
        }
        if(!is_null($status)){
            if($status == 4){
                // dd($status);
                $order = $order->where([
                    ['status', 4],
                    ['status_mail', 0]
                ]);
            }elseif($status == 5){
                $order = $order->where([
                    ['status', 4],
                    ['status_mail', 1],
                    ['status_voucher', 1],
                    ['count_voucher_sendmail', 0]
                ]);
            }elseif($status == 6){
                $order = $order->where([
                    ['status', 4],
                    ['status_mail', 1],
                    ['status_voucher', 1],
                    ['count_voucher_sendmail', 1]
                ]);
            }else{
                $order = $order->where('status', $status);
            }
        }
        if($search_Eticket == 1){
            $order = $order->join('order_traveler', 'order.order_id', '=', 'order_traveler.order_id')
                       ->where('order_traveler.type_nta', '!=', 'Voucher')
                       ->orWhereNull('order_traveler.type_nta')
                       ->select('order.*', 'order_traveler.type')
                       ->distinct();
            $order = $order->where('type', '!=', 'sim');
        }
        if($search_Voucher == 1){
            $order = $order->join('order_traveler', 'order.order_id', '=', 'order_traveler.order_id')
                       ->where('order_traveler.type_nta', '=', 'Voucher')
                       ->select('order.*')
                       ->distinct();
        }
        
        $order = $order->orderBy('order.order_id', 'desc')->paginate(10);

        foreach ($order as $o) {
            $hasCustomize = OrderTraveler::join('products', 'order_traveler.products_id', '=', 'products.products_id')
                ->where('order_traveler.order_id', $o->order_id)
                ->where('products.source', 'customize')
                ->exists();
            
            $o->has_customize_ticket = $hasCustomize;
        }
        return view('order.orderdashboardall', compact('order', 'search', 'search_Eticket', 'search_Voucher'));
    }

    public function order_dashboard_voucher(Request $request)
    {
        $search = $request->search;
        $order = Order::where('status_voucher', 1);
        if (!$search == null) {
            $order = $order->where('number_order', $search);
        }

        $order = $order->orderBy('order_id', 'desc')->paginate(10);

        return view('order.orderdashboar_voucher', compact('order', 'search'));
    }

    public function download_order_voucher(Request $request)
    {
        $orderIds = $request->input('order_ids');

        if (empty($orderIds)) {
            return response()->json(['success' => false, 'message' => 'ไม่มีรายการที่เลือก']);
        }
        $orders = Order::whereIn('order_id', $orderIds)
                       ->select('order_id','number_order', 'url_receipt_no_vat', 'url_receipt_vat')
                       ->get();
        $paths = [];
        foreach ($orders as $item) {
            if ($item->url_receipt_no_vat) {
                $paths[] = [
                    'path' => "/home/vhost/nooxs/api/" . $item->url_receipt_no_vat,
                    'name' => $item->number_order . '.pdf' // ชื่อที่ต้องการให้แสดงใน ZIP
                ];
            }
            if ($item->url_receipt_vat) {
                $paths[] = [
                    'path' => "/home/vhost/nooxs/api/" . $item->url_receipt_vat,
                    'name' => $item->number_order . '_vat.pdf' // ชื่อที่ต้องการให้แสดงใน ZIP
                ];
            }
        }
        if (empty($paths)) {
            return response()->json(['success' => false, 'message' => 'ไม่พบไฟล์สำหรับดาวน์โหลด']);
        }
        // สร้างไฟล์ ZIP
        $zipFileName = 'Order_Receipts' . time() . '.zip';
        $zipPath = storage_path($zipFileName);
        $zip = new \ZipArchive;
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
            foreach ($paths as $file) {
                if (file_exists($file['path'])) {
                    $zip->addFile($file['path'], $file['name']); // ใช้ชื่อที่กำหนดเองใน ZIP
                }
            }
            $zip->close();
        } else {
            return response()->json(['success' => false, 'message' => 'ไม่สามารถสร้างไฟล์ zip ได้']);
        }
        // ส่งไฟล์ ZIP ให้ผู้ใช้ดาวน์โหลด โดยตั้งชื่อไฟล์ใหม่และลบหลังจากการส่งเสร็จสิ้น
        return response()->download($zipPath)->deleteFileAfterSend(true);
    }
    public function update_order_email(Request $request)
    {
        // // Validate the request data
        $request->validate([
            // 'order_id' => 'required|exists:orders,id', // Adjust the table and column names as necessary
            'email' => 'required|email'
        ]);

        try {
            // Find the order by ID
            $order = Order::find($request->order_id);

            // Update the email
            $order->email = $request->email;
            $order->save();

            // Return a success response
            return response()->json(['success' => true, 'message' => 'Email updated successfully.']);
        } catch (\Exception $e) {
            // Return an error response
            return response()->json(['success' => false, 'message' => 'Failed to update email.'], 500);
        }
    }

    public function addTrackingNumber(Request $request)
    {
        $orderId = $request->input('order_id');
        $trackingNumber = $request->input('tracking_number');

        // Update the order with the tracking number
        Order::where('order_id', $orderId)->update(['tracking' => $trackingNumber]);

        return redirect()->route('order_dashboard')->with('success', 'Tracking number added successfully.');
    }

    public function updateTrackingNumber(Request $request)
    {
        try {
            // 1. ตรวจสอบความถูกต้องของข้อมูล (Validation)
            $request->validate([
                'order_id' => 'required|exists:order_traveler,order_id', // 'order_traveler' คือชื่อตารางที่คุณต้องการตรวจสอบ
                'tracking_number' => 'nullable|string|max:255'
            ]);

            // 2. ค้นหา Order
            // ตรวจสอบว่า Order Model ของคุณ map กับตาราง 'order_traveler' หรือไม่
            // ถ้า Order Model ของคุณคือ Order และตารางคือ 'orders' คุณอาจต้องเปลี่ยน 'order_traveler'
            $order = Order::where('order_id', $request->order_id)->first(); // ใช้ where().first() แทน findOrFail() หาก order_id ไม่ใช่ Primary Key

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found.'
                ], 404);
            }

            // 3. อัปเดต Tracking Number
            $order->tracking_number = $request->tracking_number;
            $order->save();

            // 4. เรียก API เพื่อส่งอีเมลแจ้งลูกค้า
            // ตรวจสอบ URL ของ API นี้ให้แน่ใจว่าถูกต้องและพร้อมใช้งาน
            try {
                $mailApiUrl = 'https://apidev.japanallpass.com/api/order/send_mail_limon_tracking';
                $response = Http::post($mailApiUrl, [
                    'tracking_number' => $request->tracking_number,
                    // คุณอาจต้องการส่งข้อมูลเพิ่มเติม เช่น order_id, email ของลูกค้า ไปยัง API ส่งอีเมล
                    // 'order_id' => $order->order_id,
                    // 'email' => $order->email, // ตรวจสอบว่า $order มีคอลัมน์ 'email'
                ]);

                // ตรวจสอบผลลัพธ์จาก API ส่งอีเมล
                if ($response->successful()) {
                    Log::info('Successfully called mail API for tracking number: ' . $request->tracking_number);
                    // หาก API ส่งอีเมลกลับข้อมูลสถานะที่ละเอียดกว่านี้ คุณสามารถตรวจสอบได้ที่นี่
                    // เช่น: if ($response->json('status') === 'success') { ... }
                } else {
                    // หาก API ส่งอีเมลตอบกลับมาด้วยสถานะที่ไม่สำเร็จ (4xx, 5xx)
                    Log::error('Mail API call failed for tracking number: ' . $request->tracking_number .
                                ' Status: ' . $response->status() .
                                ' Response: ' . $response->body());
                    // คุณอาจจะเลือกส่ง error นี้กลับไปให้ frontend หรือแค่บันทึก log ไว้
                }

            } catch (\Throwable $mailException) {
                // ดักจับข้อผิดพลาดที่เกิดขึ้นระหว่างการเรียก API (เช่น Network issues)
                Log::error('Error calling mail API for tracking number: ' . $request->tracking_number .
                            ' Error: ' . $mailException->getMessage());
                // ในกรณีนี้ Tracking Number ถูกบันทึกไปแล้ว แต่อีเมลอาจมีปัญหา
                // คุณอาจแจ้งเตือนผู้ดูแลระบบ หรือพิจารณาให้งานนี้ไปอยู่ใน Queue
            }

            // 5. ส่ง Response กลับไปให้ Frontend
            // Backend จะบอก Frontend ว่าการอัปเดต Tracking Number สำเร็จแล้ว
            // โดยการส่งอีเมลได้ดำเนินการไปใน Backend แล้ว
            return response()->json([
                'success' => true,
                'message' => 'Tracking number updated successfully and email sending process initiated.'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // ดักจับข้อผิดพลาดจากการ validate
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: ' . $e->getMessage(),
                'errors' => $e->errors()
            ], 422); // ใช้ 422 Unprocessable Entity สำหรับ validation errors
        } catch (\Exception $e) {
            // ดักจับข้อผิดพลาดทั่วไป
            Log::error('Failed to update tracking number or handle order: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update tracking number: ' . $e->getMessage()
            ], 500);
        }
    }
    // public function updateTrackingNumber(Request $request)
    // {
    //     try {
    //         $request->validate([
    //             'order_id' => 'required|exists:order_traveler,order_id',
    //             'tracking_number' => 'nullable|string|max:255'
    //         ]);

    //         $order = Order::findOrFail($request->order_id);
    //         $order->tracking_number = $request->tracking_number;
    //         $order->save();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Tracking number updated successfully'
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to update tracking number: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }
    // public function updateTrackingNumberTraveler(Request $request)
    // {
    //     try {
    //         $request->validate([
    //             'order_traveler_id' => 'required|exists:order_traveler,order_traveler_id',
    //             'tracking_number' => 'nullable|string|max:255'
    //         ]);

    //         $orderTraveler = OrderTraveler::findOrFail($request->order_traveler_id);
    //         $orderTraveler->tracking_number = $request->tracking_number;
    //         $orderTraveler->save();

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Tracking number updated successfully'
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to update tracking number: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function send_voucher_email(Request $request){
        try {
            $number_order =  $request->number_order;
            $tracking_no =  $request->tracking_no;
            $email =  $request->email;
            $order_id =  $request->order_id;

            // Create the data array
            $data = [
                "number_order" => $number_order,
                "tracking_no" => $tracking_no,
                "email" => $email
            ];

            // Make the HTTP request using Laravel's Http client
            $response = Http::withHeaders([
                'Content-Type' => 'application/json'
            ])->post('https://api.japanallpass.com/api/order/sendmailvoucher', $data);

            //ส่ง Teragram voucher

            // Check if the response is successful
            if ($response->successful()) {
                $order = Order::find($order_id);
                $order->increment('count_voucher_sendmail');
                $this->sendVoucherNotification($order_id, $tracking_no);

                return response()->json(['success' => true, 'message' => 'Send Email successfully.']);
            } else {
                return response()->json(['success' => false, 'message' => 'Failed to Send Email.'], 500);
            }
        } catch (\Exception $e) {
            // Return an error response
            return response()->json(['success' => false, 'message' => 'Failed to Send Email.'], 500);
        }
    }
    public function order_account_dashboard(Request $request)
    {
        // ตรวจสอบการอัปเดตข้อมูลครั้งสุดท้าย
        $lastUpdate = cache()->get('daily_order_summary_last_update');

        // หากข้อมูลยังไม่ถูกอัปเดตในวันนี้ ให้ทำการอัปเดต
        if (!$lastUpdate || $lastUpdate != now()->toDateString()) {
            $today = now()->subDay()->toDateString();
            $orderSummary = DB::table('order')
                ->select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('COUNT(*) as total_orders'),
                    DB::raw('SUM(price) as total_price')
                )
                ->whereDate('created_at', $today)
                ->groupBy('date')
                ->first();

            DB::table('order_daily_summaries')->updateOrInsert(
                ['date' => $today],
                [
                    'total_orders' => $orderSummary->total_orders ?? 0,
                    'total_price' => $orderSummary->total_price ?? 0,
                ]
            );

            // บันทึกการอัปเดตข้อมูลล่าสุดใน cache เพื่อใช้ในการตรวจสอบในวันถัดไป
            cache()->put('daily_order_summary_last_update', now()->toDateString());
        }

        // ดึงข้อมูลคำสั่งซื้อเพื่อแสดงผล
        $order = DB::table('order')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(price) as total_price')
            )
            ->groupBy('date')
            ->paginate(10);

        return view('order.order_account.dashboard', compact('order'));
    }
    public function orderEticket_dashboard(Request $request)
    {
        $search = $request->search;

        $order = Order::query()
                    ->join('order_traveler', 'order.order_id', '=', 'order_traveler.order_id')
                    ->where(function ($query) {
                        $query->where('order_traveler.type_nta', '!=', 'Voucher')
                                ->orWhereNull('order_traveler.type_nta');
                    })
                    ->where('order_traveler.type', '!=', 'sim')
                    ->select(
                        'order.number_order',
                        'order.status',
                        'order.prefix',
                        'order.firstname',
                        'order.lastname',
                        'order.phone_number',
                        'order.email',
                        'order.sum_price', // เพิ่มใน SELECT
                        'channel_code',
                        'url_receipt',
                        'url_receipt_no_vat',
                        'url_receipt_vat',
                        DB::raw('MAX(order.order_id) as order_id'),
                        DB::raw('MAX(order.created_at) as created_at'),
                        DB::raw('GROUP_CONCAT(DISTINCT order_traveler.type SEPARATOR ", ") as type') // รวม type แบบไม่ซ้ำ
                    )
                    ->groupBy(
                        'order.number_order',
                        'order.status',
                        'order.prefix',
                        'order.firstname',
                        'order.lastname',
                        'order.phone_number',
                        'order.email',
                        'order.sum_price',// เพิ่มใน GROUP BY
                        'order.channel_code',
                        'order.url_receipt',
                        'order.url_receipt_no_vat',
                        'order.url_receipt_vat',
                    ); // เพิ่มทุกคอลัมน์ใน SELECT ที่ไม่ได้ Aggregated ลงใน GROUP BY

        if (!empty($search)) {
            $order = $order->where('order.number_order', 'like', '%' . $search . '%'); // รองรับการค้นหาบางส่วน
        }

        $order = $order->orderBy('order_id', 'desc')->paginate(10);

        return view('order.orderdashboar_eticket', compact('order', 'search'));
    }

    public function send_eticket_email(Request $request){
        try {
            $number_order =  $request->number_order;
            $tracking_no =  $request->tracking_no;
            $email =  $request->email;
            $order_id =  $request->order_id;

            // Create the data array
            $data = [
                "number_order" => $number_order,
                "tracking_no" => $tracking_no,
                "email" => $email
            ];

            // Make the HTTP request using Laravel's Http client
            // $response = Http::withHeaders([
            //     'Content-Type' => 'application/json'
            // ])->post('https://api.japanallpass.com/api/order/sendmailvoucher', $data);
            $response = Http::withHeaders([
                'Content-Type' => 'application/json'
            ])->post('http://localhost:3003/api/order/sendmailEticket', $data);
            // Check if the response is successful
            if ($response->successful()) {
                $order = Order::find($order_id);
                $order->increment('count_voucher_sendmail');

                return response()->json(['success' => true, 'message' => 'Send Email successfully.']);
            } else {
                return response()->json(['success' => false, 'message' => 'Failed to Send Email.'], 500);
            }
        } catch (\Exception $e) {
            // Return an error response
            return response()->json(['success' => false, 'message' => 'Failed to Send Email.'], 500);
        }
    }

    public function currency_daily_list(Request $request){
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $currency_daily_list = CurrencyDaily::orderBy('currency_id', 'desc')->paginate(10);

        // dd($currency_daily_list);


        return view('order.dashbord_currency_daily_list', compact('currency_daily_list', 'start_date','end_date'));
    }
    public function exportExcel(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $status = $request->input('status');
        $order = Order::query();
        if (!is_null($startDate) && !is_null($endDate)) {
            // กรณีที่มี startDate และ endDate
            $order->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
        } elseif (!is_null($startDate) && is_null($endDate)) {
            // กรณีที่มีเฉพาะ startDate
            $order->whereDate(DB::raw('DATE(created_at)'), $startDate);
        } elseif (is_null($startDate) && !is_null($endDate)) {
            // กรณีที่มีเฉพาะ endDate
            $order->whereBetween(DB::raw('DATE(created_at)'), ["2023-01-1", $endDate]);
        }
        if(!is_null($status)){
            $order = $order->where('status', $status);
        }
        $GlobalModel = new GlobalModel();
        $orders = $order->select('order_id','prefix','firstname','lastname','number_order', 'email', 'phone_number','channel_code','sum_price','status','created_at')->get()
        ->map(function ($order) use ($GlobalModel) {
                return [
                    'number_order' => $order->number_order,
                    'name' => $GlobalModel->get_prefix($order->prefix) . ' ' . $order->firstname . ' ' . $order->lastname,
                    'email' => $order->email,
                    'phone_number' => $order->phone_number,
                    'date' => $order->created_at->format('Y-m-d'), // ✅ แสดงเฉพาะวันเดือนปี
                    'time' => $order->created_at->format('H:i:s'), // ✅ แสดงเฉพาะ "เวลา" เท่านั้น
                    'address' => $GlobalModel->get_address_order($order->order_id),
                    'sum_price' => $order->sum_price,
                    'channel_code' =>
                        $order->channel_code == 'CC' ? "บัตรเครดิต" :
                        ($order->channel_code == 'MobileBanking' ? "MobileBanking" :
                        (in_array($order->channel_code, ['QR', 'PPQR']) ? "QR Code" : "สถานะไม่ถูกต้อง")),
                    'status' =>
                        $order->status == 0 ? "ยังไม่ได้ชำระ" :
                        ($order->status == 1 ? "ชำระสินค้าแล้ว" :
                        ($order->status == 2 ? "ยืนยันคำสั่งซื้อ" :
                        ($order->status == 3 ? "ซื้อสินค้าสำเร็จ" : "สถานะไม่ถูกต้อง"))),
                ];
            });
        return Excel::download(new class($orders) implements FromCollection, WithHeadings {
            protected $orders;

            public function __construct($orders)
            {
                $this->orders = $orders;
            }

            public function collection()
            {
                return new Collection($this->orders);
            }

            public function headings(): array
            {
                return ['number_order','ชื่อผู้สั่งซื้อ','Email','Phone','วันที่สั่งซื้อ','เวลาสั่งซื้อ','ที่อยู่','ยอดซื้อ','วิธีชำระ','สถานะ'];
            }
        }, 'orders.xlsx');
    }
    public function exportReceipt(Request $request)
    {
        $orderIds = $request->input('order_ids');
        if (empty($orderIds)) {
            return response()->json(['success' => false, 'message' => 'ไม่มีรายการที่เลือก']);
        }
        $orders = Order::whereIn('order_id', $orderIds)
                       ->select('order_id','number_order', 'url_receipt_no_vat', 'url_receipt_vat')
                       ->get();
        $paths = [];
        foreach ($orders as $item) {
            if ($item->url_receipt_no_vat) {
                $paths[] = [
                    'path' => "/home/vhost/nooxs/api/" . $item->url_receipt_no_vat,
                    'name' => $item->number_order . '.pdf' // ชื่อที่ต้องการให้แสดงใน ZIP
                ];
            }
            if ($item->url_receipt_vat) {
                $paths[] = [
                    'path' => "/home/vhost/nooxs/api/" . $item->url_receipt_vat,
                    'name' => $item->number_order . '_vat.pdf' // ชื่อที่ต้องการให้แสดงใน ZIP
                ];
            }
        }
        if (empty($paths)) {
            return response()->json(['success' => false, 'message' => 'ไม่พบไฟล์สำหรับดาวน์โหลด']);
        }
        // สร้างไฟล์ ZIP
        $zipFileName = 'Order_Receipts' . time() . '.zip';
        $zipPath = storage_path($zipFileName);
        $zip = new \ZipArchive;
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
            foreach ($paths as $file) {
                if (file_exists($file['path'])) {
                    $zip->addFile($file['path'], $file['name']); // ใช้ชื่อที่กำหนดเองใน ZIP
                }
            }
            $zip->close();
        } else {
            return response()->json(['success' => false, 'message' => 'ไม่สามารถสร้างไฟล์ zip ได้']);
        }
        // ส่งไฟล์ ZIP ให้ผู้ใช้ดาวน์โหลด โดยตั้งชื่อไฟล์ใหม่และลบหลังจากการส่งเสร็จสิ้น
        return response()->download($zipPath)->deleteFileAfterSend(true);
    }
    public function editOrder($id, Request $request)
    {
        $order = Order::where('order_id', $id)->first();
        $province = Province::all();
        $amphur = Amphur::where('province_id', $order->province_id)->get();
        $district = District::where('amphur_id', $order->amphur_id)->get();

        return view('order.edit_order', compact('order','district','amphur','province'));
    }

    public function post_editOrder(Request $request)
    {
        $order_id = $request->id;
        $firstname = $request->firstname;
        $lastname = $request->lastname;
        $email = $request->email;
        $phone_number = $request->phone_number;
        $address = $request->address;
        $amphur = $request->amphur;
        $district = $request->district;
        $postal_code = $request->postal_code;

        $districtId = District::where('district_id', $district)->pluck('district_id')->first();
        $amphurId = Amphur::where('amphur_id', $amphur)->pluck('amphur_id')->first();

        $order = Order::find($order_id);
            $order->firstname =  $firstname;
            $order->lastname =  $lastname;
            $order->email =  $email;
            $order->phone_number =  $phone_number;
            $order->address =  $address;
            $order->district_id =  $districtId;
            $order->amphur_id =  $amphurId;
            $order->postal_code =  $postal_code;
            $order->save();
    }

    public function upload_customize_ticket_pdf(Request $request)
    {
        try {
            $request->validate([
                'pdf' => 'required|file|mimes:pdf',
                'order_traveler_id' => 'required|numeric',
            ]);

            $pdf = $request->file('pdf');

            $NOOXS_API_ENDPOINT_URL = env('NOOXS_API_ENDPOINT_URL');
            $response = Http::attach(
                'pdf', file_get_contents($pdf), $pdf->getClientOriginalName()
            )->post($NOOXS_API_ENDPOINT_URL.'/api/order/save_pdf_limon_customize_ticket', [
                'order_traveler_id' => $request->order_traveler_id,
            ]);

            $update_voucher_path = OrderTraveler::where('order_traveler_id', $request->order_traveler_id)->first();
            $update_voucher_path->path_vouher = $response->json('path');
            $update_voucher_path->save();

            // ตรวจสอบว่าการอัปโหลดสำเร็จหรือไม่
            if ($response->successful()) {
                $pdfPath = $response->json('path'); // กรณี API ส่ง path กลับมา
                return redirect()->back()->with('success', 'PDF uploaded successfully to: ' . $pdfPath);
            } else {
                // กรณี API ตอบกลับด้วย error
                $error = $response->json('message') ?? 'Unable to upload PDF.';
                return redirect()->back()->with('error', 'Upload failed: ' . $error);
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            // Log error และแสดงข้อความที่เหมาะสม
            \Log::error('PDF Upload Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'เกิดข้อผิดพลาดขณะอัปโหลดไฟล์: ' . $e->getMessage());
        }
    }

    public function send_email_customize_ticket_pdf(Request $request)
    {
        try {
            $request->validate([
                'number_order' => 'required|string',
            ]);
    
            $NOOXS_API_ENDPOINT_URL = env('NOOXS_API_ENDPOINT_URL');
            $response = Http::post($NOOXS_API_ENDPOINT_URL.'/api/order/send_mail_limon_and_custom_order', [
                'number_order' => $request->number_order,
            ]);
    
            // ตรวจสอบว่าการอัปโหลดสำเร็จหรือไม่
            if ($response->successful()) {
                $update_status_mail_custom = Order::where('number_order', $request->number_order)->first();
                
                // Correct use of increment() here
                $update_status_mail_custom->increment('status_mail_custom'); 
                
                return response()->json([
                    'success' => true,
                    'message' => 'Send mail successfully to: ' . $request->number_order,
                ]);
            } else {
                // กรณี API ตอบกลับด้วย error
                $error = $response->json('message') ?? 'Unable to send mail.';
                return response()->json([
                    'success' => false,
                    'message' => 'Sending mail failed: ' . $error,
                ]);
            }
    
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            // Log error และแสดงข้อความที่เหมาะสม
            \Log::error('Mail Sent Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'เกิดข้อผิดพลาดขณะส่งอีเมล: ' . $e->getMessage());
        }
    }

    public function resend_email(Request $request)
{
    try {
        $order = Order::where('number_order', $request->number_order)->first();

        if (!$order) {
            return redirect()->back()->with('error', 'ไม่พบคำสั่งซื้อนี้');
        }
        $order->status_mail = 0;
        $order->save();

        $count_log = OrderSendMailCountLogV2::where('number_order', $request->number_order)->first();
        if (!$count_log) {
            OrderSendMailCountLogV2::create([
                'number_order' => $request->number_order,
                'count' => 1,
            ]);
        } else {
            $count_log->count += 1;
            $count_log->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'ตั้งค่าส่งอีเมลใหม่เรียบร้อยแล้ว'
        ]);

    } catch (\Exception $e) {
        Log::error('Mail Sent Error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'เกิดข้อผิดพลาดขณะส่งอีเมล: ' . $e->getMessage());
    }
}

}

