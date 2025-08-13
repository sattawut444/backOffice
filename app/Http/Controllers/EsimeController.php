<?php

namespace App\Http\Controllers;


use App\Models\Order;
use App\Models\Products;
use App\Models\Products_Plans;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
// Airalo
use App\Models\AiraloOrder;
use App\Models\AiraloPackages;
use App\Models\AiraloOperators;
use App\Models\AiraloType;
// Vacay
use App\Models\VacayOrder;
use App\Models\VacayPackages;
use App\Models\VacayRegion;

class EsimeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function usageAiralo($data, $token)
    {   
    foreach ($data as $item) {
        // เข้าถึงค่า iccid ของแต่ละ item
        $iccid = $item->iccid;  // กำหนดค่า iccid
        $url = "https://partners-api.airalo.com/v2/sims/$iccid/usage";  // URL สำหรับส่งคำขอ GET
        // เริ่มต้นการทำงาน cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $token",  // ใช้ Bearer token
            "Accept: application/json"
        ]);
        // ส่งคำขอ GET และเก็บผลลัพธ์
        $response = curl_exec($ch);
        // ตรวจสอบข้อผิดพลาด
        if (curl_errno($ch)) {
            dd("err");
            echo 'Curl error: ' . curl_error($ch);
        } else {
            // แสดงผลลัพธ์ที่ได้จาก API
            $ResponseData = json_decode($response, true);
            // เก็บผลลัพธ์ใน array remaining
            $item->remaining = $ResponseData['data']['remaining'] ?? 0;
            $item->voice = $ResponseData['data']['remaining_voice'] ?? 0;
            $item->text = $ResponseData['data']['remaining_text'] ?? 0;
            $item->status = $ResponseData['data']['status'] ?? 0;
            $item->expired_at = $ResponseData['data']['expired_at'] ?? 0;
        }
        // ปิดการทำงานของ cURL
        curl_close($ch);
    }
    // คืนค่าผลลัพธ์ทั้งหมด
    return $data;
    }
    public function tokenAiralo()
    {
        $bodyData = [
            // partners ----------------------------------------------------
            'client_id' =>'c7cad169eb3b1609aca8ff24cf6806be',
            'client_secret' =>'6W1fpjzYh6gg3S8nuBCwtfP2mqHh8B8hseRKbYbv',
            'grant_type' =>'client_credentials'
            // sandbox -----------------------------------------------------
            // 'client_id' =>'01eca2e4e5cf06eef3f542e0227ff733',
            // 'client_secret' =>'fl27vgUdDa4dHxWMrkoFF4JSyntPV2XeaSPSGtS8',
            // 'grant_type' =>'client_credentials'
        ];

        $ch = curl_init();
        //https://partners-api.airalo.com
        //sandbox-partners-api.airalo.com
        curl_setopt($ch, CURLOPT_URL, 'https://partners-api.airalo.com/v2/token');
        // curl_setopt($ch, CURLOPT_URL, 'https://sandbox-partners-api.airalo.com/v2/token');
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($bodyData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
        ]);
        $response = curl_exec($ch);
        
        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);
        } else {
            curl_close($ch);
            $responseData = json_decode($response);
            $token = $responseData->data->access_token;
        }
        return $token;
    }
    public function OrderAiralo(Request $request)
    {
        $search = $request->search;
        // ดึงข้อมูล order_id จาก VacayOrder ที่ status = 2
        $data = AiraloOrder::join('order_traveler', 'arl_order_esim.order_traveler_id', '=', 'order_traveler.order_traveler_id')
            ->join('order', 'order_traveler.order_id', '=', 'order.order_id')
            ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
            ->join('products_plans', 'order_traveler.products_plans_id', '=', 'products_plans.products_plans_id')
            ->join('arl_packages', 'products_plans.airalo_plans_id', '=', 'arl_packages.id')
            ->select('order.number_order','products.product_name','arl_order_esim.order_sim_id','arl_order_esim.iccid','arl_packages.data','arl_packages.day','arl_order_esim.qrcode_url','arl_order_esim.created_at');
        if ($search != null) {
            $data->where('arl_order_esim.iccid', 'like', '%' . $search . '%');
        }

        $count = $data->count();

        $data = $data->paginate(20);

        $token = $this->tokenAiralo();
        $data = $this->usageAiralo($data,$token);
        // dd($data);

        return view('e_sime.dashboardAiralo', compact('search', 'count', 'data'));
    }
    public function usageVacay($data)
    {   
    foreach ($data as $item) {
        // เข้าถึงค่า iccid ของแต่ละ item
        $username = 'japanallpass';
        $password = '7OMfsItqcFV5nLX';
        // สร้าง Basic Auth header
        $authHeader = "Basic " . base64_encode("$username:$password");

        // echo "customerId: ".$paramsData->customerId."\n";
        $customerId = 11201; // กำหนด customerId
        $orderId = $item->orderId;       // กำหนด orderId
        $url = "https://api-esim.vacay.asia/th/rest/V1/vacayapi/track/getUsage/customerId/$customerId/orderId/$orderId";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // ตั้งค่า HTTP Headers รวมถึง Authorization และ Content-Type
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: $authHeader",
            "Content-Type: application/json"
        ]);
        // ส่งคำขอ GET และเก็บผลลัพธ์
        $response = curl_exec($ch);
        // ตรวจสอบข้อผิดพลาด
        if (curl_errno($ch)) {
            dd("err");
            echo 'Curl error: ' . curl_error($ch);
        } else {
            // แสดงผลลัพธ์ที่ได้จาก API
            $ResponseData = json_decode($response, true);
            // เก็บผลลัพธ์ใน array remaining
            $item->usage = $ResponseData['data']['packages'][0]['totalUsageMb'] ?? 0;
            $item->remaining = number_format((($item->totalGB * 1024) - $item->usage) / 1024, 2);
            $item->voice = $ResponseData['data']['packages'][0]['remaining_voice'] ?? 0;
            $item->text = $ResponseData['data']['packages'][0]['remaining_text'] ?? 0;
            $item->status = $ResponseData['data']['packages'][0]['trackUsage'] ?? 0;
            $item->activeTime = $ResponseData['data']['packages'][0]['activeTime'] ?? 0;
            $item->expired_at = $ResponseData['data']['packages'][0]['expireTime'] ?? 0;
        }
        // ปิดการทำงานของ cURL
        curl_close($ch);
    }
    // คืนค่าผลลัพธ์ทั้งหมด
    return $data;
    }
    public function OrderVacay(Request $request)
    {
        $search = $request->search;
        // dd($search);
        $search2 = $request->search2;
        // ดึงข้อมูล order_id จาก VacayOrder ที่ status = 2
        $data = VacayOrder::join('order', 'vc_order.order_id', '=', 'order.order_id')
            ->join('vc_orderdetail', 'vc_order.id', '=', 'vc_orderdetail.vc_order_id')
            ->join('order_traveler', 'vc_order.order_traveler_id', '=', 'order_traveler.order_traveler_id')
            ->join('products', 'order_traveler.products_id', '=', 'products.products_id')
            ->join('vc_packages', 'products.id_api', '=', 'vc_packages.id')
            ->select('order.number_order','vc_order.orderId','vc_orderdetail.iccid','products.product_name','vc_packages.totalGB','vc_packages.validity_date','vc_order.url','vc_order.created_at','vc_order.updated_at')
            ->where('vc_order.status', '=', 2);
        // dd($data);

        if ($search != null) {
            $data->where('vc_orderdetail.iccid', 'like', '%' . $search . '%');
        }

        $count = $data->count();

        $data = $data->paginate(20);
        $data = $this->usageVacay($data);
        // $data = Remaining = 
        // dd($data->);

        return view('e_sime.dashboardVacay', compact('search', 'count', 'data'));
    }
    
}
