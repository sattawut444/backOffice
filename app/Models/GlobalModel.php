<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GlobalModel extends Model
{
    use HasFactory;

    public function get_name_product_linktivity_plan_adults($id, $product_linktivity_plan_id)
    {
        $product_linktivity_plan = ProductPlanLinktivity::find($product_linktivity_plan_id);

        $adults = OrderStep2::where('order_step1_id', $id)->where('card_status', 1)->count();
        $name = $product_linktivity_plan->title . '(adults)' . '(' . $adults . 'ชิ้น)';


        return $name;
    }

    public function get_name_product_linktivity_plan_childs($id, $product_linktivity_plan_id)
    {
        $product_linktivity_plan = ProductPlanLinktivity::find($product_linktivity_plan_id);

        $childs = OrderStep2::where('order_step1_id', $id)->where('card_status', 2)->count();
        $name = $product_linktivity_plan->title . '(childs)' . '(' . $childs . 'ชิ้น)';


        return $name;
    }

    public function get_name_role($id)
    {
        $role = RoleModel::find($id);

        return $role->name;
    }
    public function get_hotel_type($id)
    {
        $role = HotelUserType::find($id);

        return $role->name;
    }

    public function get_form_linkivity()
    {
        $form[0] = array(
            "id" => 1,
            "name" => "FORM 1 : ข้อมูลออกตั๋ว ใส่ชื่อ-นามสกุล (ภาษาอังกฤษ)"
        );

        $form[1] = array(
            "id" => 2,
            "name" => "FORM 2 : ข้อมูลออกตั๋ว ใส่ชื่อ-นามสกุล (ภาษาอังกฤษ), วันเดือนปีเกิด"
        );

        $form[2] = array(
            "id" => 3,
            "name" => "FORM 3 : ข้อมูลออกตั๋ว  ไม่ใส่ ชื่อ-นามสกุล"
        );

        $form[4] = array(
            "id" => 4,
            "name" => "FORM 4 : ระบุวันที่ + เวลา เข้าชม ข้อมูลออกตั๋ว  ไม่ใส่ ชื่อ-นามสกุล"
        );

        $form[5] = array(
            "id" => 5,
            "name" => "FORM 5 : ระบุวันที่เข้าชม ข้อมูลออกตั๋ว  ไม่ใส่ ชื่อ-นามสกุล"
        );

        return $form;
    }

    public function get_full_name_user($id)
    {
        $user = User::find($id);

        // Check if the user was found
        if ($user) {
            return $user->firstname . " " . $user->lastname;
        } else {
            return "ไม่ได้ระบุ";  // Return a default message or handle as needed
        }
    }

    public function get_DiscountType()
    {
        $DiscountType[0] = array(
            "id" => 1,
            "name" => "เปอร์เซ็นส่วนลด"
        );

        $DiscountType[1] = array(
            "id" => 2,
            "name" => "ส่วนลดรวม(บาท)"
        );

        $DiscountType[2] = array(
            "id" => 3,
            "name" => "ส่วนลดสินค้าต่อหน่วย(บาท)"
        );

        return $DiscountType;
    }

    public function get_DiscountType_name($id)
    {
        $DiscountType[0] = array(
            "id" => 1,
            "name" => "เปอร์เซ็นส่วนลด"
        );

        $DiscountType[1] = array(
            "id" => 2,
            "name" => "ส่วนลดรวม(บาท)"
        );

        $DiscountType[2] = array(
            "id" => 3,
            "name" => "ส่วนลดสินค้าต่อหน่วย(บาท)"
        );

        foreach ($DiscountType as $item) {
            if ($item['id'] === $id) {
                return $item['name'];
            }
        }
    }

    public function get_code_products($code)
    {
        // ค้นหา code_products ล่าสุดที่ตรงกับเงื่อนไข
        $latestProductCode = ListProducts::where('code_products', 'LIKE', '%' . $code . '%')->orderBy('code_products', 'DESC')->first();

        if ($latestProductCode) {
            $codeFromDb = $latestProductCode->code_products;


            // ใช้ regex เพื่อแยกส่วนข้อความและตัวเลข
            if (preg_match("/($code)(\d+)/", $codeFromDb, $matches)) {
                $textPart = $matches[1];  // 'JPLNT'
                $numberPart = $matches[2]; // '0002'

                // เพิ่มตัวเลขส่วนที่สองขึ้น 1
                $newNumberPart = str_pad((int)$numberPart + 1, strlen($numberPart), '0', STR_PAD_LEFT);

                // รวมข้อความและตัวเลขเพื่อสร้าง code_products ใหม่
                $newCodeProducts = $textPart . $newNumberPart;

                return $newCodeProducts;
            }
        } else {


            $newCodeProducts = $code . "0001";
            return $newCodeProducts;
        }
    }

    public function get_code_products_plans($code)
    {
        $latestProductCode = ListProducts::where('code_products_plans', 'LIKE', '%' . $code . '%')->orderBy('code_products_plans', 'DESC')->first();

        if ($latestProductCode) {
            $codeFromDb = $latestProductCode->code_products_plans;
            if (preg_match("/(.*-)(\d+)$/", $codeFromDb, $matches)) {
                $prefix = $matches[1]; // 'JPLNT0001-'
                $number = $matches[2]; // '2'

                // เพิ่มตัวเลขท้ายหลังเครื่องหมาย '-' ขึ้น 1
                $newNumber = (int)$number + 1;

                // รวมกลับเป็น code_products_plans ใหม่
                $newCodeProducts = $prefix . $newNumber;

                return $newCodeProducts;
            }
        } else {
            $newCodeProducts = $code . "-1";
            return $newCodeProducts;
        }
    }

    public function get_code_for_coupons_products($coupons_id)
    {
        // Fetching the products related to the coupon
        $coupons_products = DB::table('coupons_products')
            ->join('list_products', 'list_products.list_products_id', '=', 'coupons_products.list_products_id')
            ->where('coupons_products.coupons_id', $coupons_id)
            ->select('list_products.*')
            ->get();

        // Initialize an empty array to store individual codes
        $list = [];


        // Loop through each item and collect the appropriate codes
        foreach ($coupons_products as $item) {
            if ($item->code_products_plans === null || $item->code_products_plans === "0") {
                $list[] = "[" . $item->code_products . "]";
            } else {
                $list[] = "[" . $item->code_products_plans . "]";
            }
        }

        // Join the array elements into a single string, separated by a space
        $formatted_lines = [];
        $chunk_size = 3; // Number of codes per line

        // Create chunks of $chunk_size and join each chunk into a line
        foreach (array_chunk($list, $chunk_size) as $chunk) {
            $formatted_lines[] = implode(' ', $chunk);
        }

        // Join the formatted lines with a newline character
        $resulting_list = implode("\n", $formatted_lines);

        return $resulting_list;
    }

    public function get_code_for_coupons_products_no($coupons_id)
    {
        // Fetching the products related to the coupon
        $coupons_products = DB::table('coupons_products_no')
            ->join('list_products', 'list_products.list_products_id', '=', 'coupons_products_no.list_products_id')
            ->where('coupons_products_no.coupons_id', $coupons_id)
            ->select('list_products.*')
            ->get();

        // Initialize an empty array to store individual codes
        $list = [];

        // Loop through each item and collect the appropriate codes
        foreach ($coupons_products as $item) {
            if ($item->code_products_plans === null || $item->code_products_plans === "0") {
                $list[] = "[" . $item->code_products . "]";
            } else {
                $list[] = "[" . $item->code_products_plans . "]";
            }
        }

        // Join the array elements into a single string, separated by a space
        $formatted_lines = [];
        $chunk_size = 3; // Number of codes per line

        // Create chunks of $chunk_size and join each chunk into a line
        foreach (array_chunk($list, $chunk_size) as $chunk) {
            $formatted_lines[] = implode(' ', $chunk);
        }

        // Join the formatted lines with a newline character
        $resulting_list = implode("\n", $formatted_lines);

        return $resulting_list;
    }

    public function get_name_product($id)
    {
        $product = Products::find($id);

        return $product->product_name;
    }

    public function get_source_product($id)
    {
        $product = Products::find($id);

        return $product->source;
    }

    public function get_name_product_plan($id)
    {
        $product_plan = Products_Plans::find($id);

        $source = Products_Plans::join('products', 'products_plans.products_id', '=', 'products.products_id')
        ->where('products_plans.products_plans_id', $id)
        ->select('products.source')
        ->first();

        if ($product_plan) {
            if ($source && $source->source === "customize") {
                return $product_plan->name;
            } else {
                return $product_plan->day . ', ' . $product_plan->name;
            }
        }
    }

    public function get_name_product_plan_price($id)
    {
        $product_plan = Products_Plans::find($id);
        // dd($product_plan);
        if ($product_plan) {
            return $product_plan->initial_price;
        }
    }

    public function get_name_product_type($id)
    {
        $product_type = ProductType::find($id);

        return $product_type->name_type;
    }
    public function get_real_name_product_linktivity($id)
    {
        $product = Linktivity::where('id_api', $id)->first(); // ใช้ where() + first() แทน find()

        return $product ? $product->title : 'ไม่มีข้อมูลสินค้า';
    }

    public function get_address_order($id)
    {
        // Find the order with related district, amphur, and province data
        $order = Order::with(['district', 'amphur', 'province'])->find($id);

        // Check if order exists
        if (!$order) {
            return 'Order not found';
        }

        // Check if related models exist
        $districtName = $order->district ? $order->district->name : 'Unknown District';
        $amphurName = $order->amphur ? $order->amphur->name : 'Unknown Amphur';
        $provinceName = $order->province ? $order->province->name : 'Unknown Province';

        // Construct the address string
        $address = "{$order->address} {$districtName} {$amphurName} {$provinceName} {$order->postal_code}";

        return $address;
    }

    public function get_change_status($ticket_no)
    {
        // return $ticket_no;
        $url = 'https://jrpass9.nta.co.jp/get_exchange_status.aspx';
        $loginId = 'pattarapon_wic@jobbkk.co.th';
        $password = 'Nooxs12345';

        $data = "
            <REQUEST>
                <TICKET>
                    <NTA_TICKET_NO>$ticket_no</NTA_TICKET_NO>
                </TICKET>
            </REQUEST>
        ";

        $response = Http::withHeaders([
            'Cookie' => 'ASP.NET_SessionId=303pkv2ljp1kv53x4loqrwcy',
        ])->asForm()->post($url, [
            'LOGIN_ID' => $loginId,
            'PASSWORD' => $password,
            'DATA' => $data,
        ]);

        if ($response->successful()) {
            $xml = simplexml_load_string($response->body());

            // ตรวจสอบค่า ERROR_CODE ก่อน
            if ((string) $xml->TICKET->ERROR_CODE == '0') {
                $exchangeStatus = (string) $xml->TICKET->EXCHANGE_STATUS;

                if ($exchangeStatus == 0) {
                    return "ยังไม่ได้ใช่งาน";
                } else {
                    return "ใช้งานเเล้ว";
                }
            } else {
                return "ไม่ระบุ";
            }
        } else {
            return "ไม่ระบุ";
        }
    }

    public function get_prefix($id)
    {

        $prefix = Prefix::find($id);
        if ($prefix) {
            return $prefix->name_en;
        }
    }

    public function get_discount_in_products_main_categories($products_id, $main_categories_id)
    {
        $products_main_categories = ProductsMainCategories::where('products_id', $products_id)->where('main_categories_id', $main_categories_id)->get();
        return $products_main_categories[0]->discount;
    }
    public function get_url_voucher($url)
    {
        if ($url != null) {
            $base_path = env('BASE_PATH', '/home/vhost/nooxs/api/fileall/');

            $result = str_replace($base_path, '', $url);

            if (substr($result, 0, 1) === '/') {
                $result = env('FILE_API_URL', 'https://api.japanallpass.com') . "/" . env('FILE_API' , 'fileApi')  . $result;
            } else {
                $result = env('FILE_API_URL', 'https://api.japanallpass.com') . "/". env('FILE_API' , 'fileApi') . "/" . $result;
            }


            return $result;
        } else {
            return "-";
        }
    }
    public function get_name_province($id)
    {
        $province = ProvinceTrip::find($id);
        if ($province) {
            return $province->province_trip_name; // คืนค่าชื่อจังหวัด
        } else {
            return "ไม่พบข้อมูล"; // คืนค่าข้อความเมื่อไม่พบข้อมูล
        }
    }
    public function get_name_users_applications($id)
    {
        $users_applications = UsersApplications::find($id);

        // ตรวจสอบว่าพบข้อมูลหรือไม่ก่อนคืนค่า
        if ($users_applications) {
            return $users_applications->firstname . ' ' . $users_applications->lastname; // รวมค่าเป็น string
        }

        return 'ไม่พบข้อมูล';
    }

    public function get_status_text($id, $status_mail, $status_voucher, $count_voucher_sendmail )
    {
        switch ($id) {
            case 0:
                return '<span class="text-danger fw-bold">ยังไม่ได้ชำระ</span>'; // "Not yet paid"
            case 1:
                return '<span class="text-blue-500 fw-bold">ชำระสินค้าเเล้ว</span>'; // "Paid"
            case 2:
                return '<span class="text-success fw-bold">ยืนยันคำสั่งซื้อ</span>'; // "Order confirmed (Installment)"
            case 3:
                return '<span class="text-success fw-bold">ซื้อสินค้าสำเร็จ</span>'; // "Purchase completed"
            case 4:
                if ($status_mail == 0) {
                    return '<span class="text-success fw-bold">สร้างใบเสร็จสำเร็จ</span>'; // "Receipt created successfully"
                } else {
                    if ($status_voucher == 1) {
                        if ($count_voucher_sendmail == 0) {
                            return '<span class="text-warning fw-bold">รอส่งเลข Tracking</span>'; // "Awaiting Tracking number"
                        } else if ($count_voucher_sendmail == 1) {
                            return '<span class="text-success fw-bold">ส่งสินค้าสำเร็จ</span>'; // "Product shipped successfully"
                        }
                    }
                    return '<span class="text-success fw-bold">ส่งสินค้าสำเร็จ</span>'; // "Product shipped successfully"
                }
            default:
                return '<span class="text-warning fw-bold">สถานะไม่ถูกต้อง</span>'; // "Invalid status"
        }
    }

    public function get_name_plan_trip($id, $type)
    {

        if ($type != "jtr") {
            $product_plan = Products_Plans::find($id);
            return $product_plan->day;
        }
    }

    public function get_price_plan_trip($id, $type, $price_thb, $number, $check, $products_id)
    {

        if ($id != "jtr") {
            $products_plans = Products_Plans::find($id);

            $products = Products::find($products_plans->products_id);

            // ดึงวันเวลาในปัจจุบัน
            $currentDate = Carbon::now();
            $new = $currentDate->format('Y-m-d H:i:s'); // เพิ่มเวลาหลังวันที่
            $diffDay = $currentDate->diffInDays($products_plans->updated_at);

            // ราคาเริ่มต้นจาก initial_price
            $price = $products_plans->initial_price;

            // ตรวจสอบและผสานวันที่และเวลาสำหรับ promotion_start
            $promotion_start = null;
            $promotion_end = null;

            if ($products->promotion_start_date != null && $products->promotion_start_time != null) {
                $promotion_start = Carbon::createFromFormat('Y-m-d H:i:s', $products->promotion_start_date . ' ' . $products->promotion_start_time);
            }

            // ใช้ promotion_end_date และ promotion_end_time สำหรับวันที่สิ้นสุดโปรโมชั่น
            if ($products->promotion_end_date != null && $products->promotion_end_time != null) {
                $promotion_end = Carbon::createFromFormat('Y-m-d H:i:s', $products->promotion_end_date . ' ' . $products->promotion_end_time);
            }

            // ตรวจสอบช่วงโปรโมชั่น
            if ($promotion_start != null && $promotion_end != null) {
                if ($currentDate->between($promotion_start, $promotion_end)) {
                    // ถ้าอยู่ในช่วงโปรโมชั่นและมี flash sale price
                    if ($products_plans->flash_sale_price != 0.00) {
                        $price = $products_plans->flash_sale_price;
                    }
                } else {
                    // นอกช่วงโปรโมชั่น
                    if ($products_plans->price === "0.00" || $products_plans->price === "0" || $diffDay > 7) {
                        $price = $products_plans->initial_price;
                    } else {
                        $price = $products_plans->price;
                    }
                }
            } else {
                // ไม่มีข้อมูลโปรโมชั่น ให้ใช้ initial_price ถ้าเงื่อนไขตรงตามนี้
                if ($products_plans->price === "0.00" || $products_plans->price === "0" || $diffDay > 7) {
                    $price = $products_plans->initial_price;
                } else {
                    $price = $products_plans->price;
                }
            }

            // ตรวจสอบประเภทค่าเงินและแปลงค่า
            if ($type === "jpy") {
                if ($check == 1) {
                    $price_jpy = ($price / $price_thb) * $number;
                    return $price_jpy; // แปลงเป็นเงินเยนและใส่ลูกน้ำ
                } else {
                    return $price;
                }
            } else {
                if ($check == 1) {
                    $price_thb = $price * $number;
                    return $price_thb; // แปลงเป็นเงินเยนและใส่ลูกน้ำ
                } else {
                    return $price;
                }
            }
        } else {
            $date = Carbon::now()->format('Y-m-d');
            $products_plans = Products_Plans::where('day', $date)->where('products_id', $products_id)->get();
            $products_plans = Products_Plans::find($products_plans[0]->products_plans_id);

            $products = Products::find($products_plans->products_id);

            // ดึงวันเวลาในปัจจุบัน
            $currentDate = Carbon::now();
            $new = $currentDate->format('Y-m-d H:i:s'); // เพิ่มเวลาหลังวันที่
            $diffDay = $currentDate->diffInDays($products_plans->updated_at);

            // ราคาเริ่มต้นจาก initial_price
            $price = $products_plans->initial_price;

            // ตรวจสอบและผสานวันที่และเวลาสำหรับ promotion_start
            $promotion_start = null;
            $promotion_end = null;

            if ($products->promotion_start_date != null && $products->promotion_start_time != null) {
                $promotion_start = Carbon::createFromFormat('Y-m-d H:i:s', $products->promotion_start_date . ' ' . $products->promotion_start_time);
            }

            // ใช้ promotion_end_date และ promotion_end_time สำหรับวันที่สิ้นสุดโปรโมชั่น
            if ($products->promotion_end_date != null && $products->promotion_end_time != null) {
                $promotion_end = Carbon::createFromFormat('Y-m-d H:i:s', $products->promotion_end_date . ' ' . $products->promotion_end_time);
            }

            // ตรวจสอบช่วงโปรโมชั่น
            if ($promotion_start != null && $promotion_end != null) {
                if ($currentDate->between($promotion_start, $promotion_end)) {
                    // ถ้าอยู่ในช่วงโปรโมชั่นและมี flash sale price
                    if ($products_plans->flash_sale_price != 0.00) {
                        $price = $products_plans->flash_sale_price;
                    }
                } else {
                    // นอกช่วงโปรโมชั่น
                    if ($products_plans->price === "0.00" || $products_plans->price === "0" || $diffDay > 7) {
                        $price = $products_plans->initial_price;
                    } else {
                        $price = $products_plans->price;
                    }
                }
            } else {
                // ไม่มีข้อมูลโปรโมชั่น ให้ใช้ initial_price ถ้าเงื่อนไขตรงตามนี้
                if ($products_plans->price === "0.00" || $products_plans->price === "0" || $diffDay > 7) {
                    $price = $products_plans->initial_price;
                } else {
                    $price = $products_plans->price;
                }
            }

            // ตรวจสอบประเภทค่าเงินและแปลงค่า
            if ($type === "jpy") {
                if ($check == 1) {
                    $price_jpy = ($price / $price_thb) * $number;
                    return $price_jpy; // แปลงเป็นเงินเยนและใส่ลูกน้ำ
                } else {
                    return $price;
                }
            } else {
                if ($check == 1) {
                    $price_thb = $price * $number;
                    return $price_thb; // แปลงเป็นเงินเยนและใส่ลูกน้ำ
                } else {
                    return $price;
                }
            }
        }
    }

    public function get_name_users_applications_transfers($id)
    {
        $users_applications_transfers = UsersApplicationsTransfers::find($id);

        // ตรวจสอบว่าพบข้อมูลหรือไม่ก่อนคืนค่า
        if ($users_applications_transfers) {
            return $users_applications_transfers->full_name ; // รวมค่าเป็น string
        }

        return 'ไม่พบข้อมูล';
    }


    public function get_name_bank_name($id)
    {
        // ค้นหาข้อมูล Banks จาก id ที่ให้มา
        $bank = Banks::find($id);

        // ตรวจสอบว่าพบข้อมูลหรือไม่ก่อนคืนค่า
        if ($bank) {
            return $bank->bank_name_th; // คืนค่าชื่อธนาคาร
        }

        // ถ้าไม่พบข้อมูล ให้คืนค่าเป็นข้อความว่า 'ไม่พบข้อมูลธนาคาร'
        return 'ไม่พบข้อมูลธนาคาร';
    }
    public function get_name_coupons($id)
    {
        // ค้นหาข้อมูล Coupons จาก id ที่ให้มา
        $coupons = Coupons::find($id);

        // ตรวจสอบว่าพบข้อมูลหรือไม่ก่อนคืนค่า
        if ($coupons) {
            return $coupons->coupon_name; // คืนค่าชื่อคูปอง
        }

        // ถ้าไม่พบข้อมูล ให้คืนค่าเป็นข้อความว่า 'ไม่พบข้อมูลคูปอง'
        return 'ไม่พบข้อมูลคูปอง';
    }

    public function get_view($name){
        try {
            // Make the HTTP request
            $response = Http::post('https://api.japanallpass.com/api/customer/get_password', [
                'password' => $name
            ]);

            // Check if the response is successful
            if ($response->successful()) {
                $responseData = $response->json();
                $encryptPassword = $responseData['encryptPassword'] ?? null;

                // Check if we got a valid encrypted password
                if ($encryptPassword) {
                    return "https://japanallpass.com/products_view/?token=" . urlencode($encryptPassword);
                }
            }
        } catch (\Exception $e) {
            // Catch any exceptions that occur during the request
            return "Error: " . $e->getMessage();
        }
    }
    public function get_view_combo($name)
    {
        try {

            // ดึงค่า API URL จากไฟล์ .env
            $apiUrl = env('NOOXS_API_URL');
            $previewUrl = env('NOOXS_PREVIEW_URL'); // ดึงค่าจาก .env

            // Make the HTTP request
            $response = Http::post($apiUrl, [
                'password' => $name
            ]);

            // Check if the response is successful
            if ($response->successful()) {
                $responseData = $response->json();
                $encryptPassword = $responseData['encryptPassword'] ?? null;

                // Check if we got a valid encrypted password
                if ($encryptPassword) {
                    return $previewUrl . urlencode($encryptPassword);
                }
            }
        } catch (\Exception $e) {
            // Catch any exceptions that occur during the request
            return "Error: " . $e->getMessage();
        }
    }
    public function get_view_package($name)
    {
        try {

            // ดึงค่า API URL จากไฟล์ .env
            $apiUrl = env('NOOXS_API_URL');
            $previewUrl = env('NOOXS_PREVIEW_PACKAGE_URL'); // ดึงค่าจาก .env

            // Make the HTTP request
            $response = Http::post($apiUrl, [
                'password' => $name
            ]);

            // Check if the response is successful
            if ($response->successful()) {
                $responseData = $response->json();
                $encryptPassword = $responseData['encryptPassword'] ?? null;

                // Check if we got a valid encrypted password
                if ($encryptPassword) {
                    return $previewUrl . urlencode($encryptPassword);
                }
            }
        } catch (\Exception $e) {
            // Catch any exceptions that occur during the request
            return "Error: " . $e->getMessage();
        }
    }

    public function get_view_online_fair($name){
        try {
            // Make the HTTP request
            $response = Http::post('https://api.japanallpass.com/api/customer/get_password', [
                'password' => $name
            ]);
            $NOOXS_CLIENT_URL = env('NOOXS_CLIENT_URL');


            // Check if the response is successful
            if ($response->successful()) {
                $responseData = $response->json();
                $encryptPassword = $responseData['encryptPassword'] ?? null;

                // Check if we got a valid encrypted password
                if ($encryptPassword) {
                    return $NOOXS_CLIENT_URL . '/online-fair-preview?token='. urlencode($encryptPassword);
                }
            }
        } catch (\Exception $e) {
            // Catch any exceptions that occur during the request
            return "Error: " . $e->getMessage();
        }
    }

    public function get_view_article($name){
        try {
            // Make the HTTP request
            $response = Http::post('https://api.japanallpass.com/api/customer/get_password', [
                'password' => $name
            ]);
            $NOOXS_CLIENT_URL = env('NOOXS_CLIENT_URL');


            // Check if the response is successful
            if ($response->successful()) {
                $responseData = $response->json();
                $encryptPassword = $responseData['encryptPassword'] ?? null;

                // Check if we got a valid encrypted password
                if ($encryptPassword) {
                    return $NOOXS_CLIENT_URL . '/articles/preview?token='. urlencode($encryptPassword);
                }
            }
        } catch (\Exception $e) {
            // Catch any exceptions that occur during the request
            return "Error: " . $e->getMessage();
        }
    }

    public function get_name_partner_name($id)
    {

        $partner = Partner::find($id);

        // ตรวจสอบว่าพบข้อมูลหรือไม่ก่อนคืนค่า
        if ($partner) {
            return $partner->name; // คืนค่าชื่อธนาคาร
        }

        // ถ้าไม่พบข้อมูล ให้คืนค่าเป็นข้อความว่า 'ไม่พบข้อมูล'
        return 'ไม่พบข้อมูลPartner';
    }

    public function list_month(){
        $month = array(
            1 => 'มกราคม',
            2 => 'กุมภาพันธ์',
            3 => 'มีนาคม',
            4 => 'เมษายน',
            5 => 'พฤษภาคม',
            6 => 'มิถุนายน',
            7 => 'กรกฎาคม',
            8 => 'สิงหาคม',
            9 => 'กันยายน',
            10 => 'ตุลาคม',
            11 => 'พฤศจิกายน',
            12 => 'ธันวาคม'
        );

        return $month;
    }

    public function get_list_month($id){
        $month = array(
            1 => 'มกราคม',
            2 => 'กุมภาพันธ์',
            3 => 'มีนาคม',
            4 => 'เมษายน',
            5 => 'พฤษภาคม',
            6 => 'มิถุนายน',
            7 => 'กรกฎาคม',
            8 => 'สิงหาคม',
            9 => 'กันยายน',
            10 => 'ตุลาคม',
            11 => 'พฤศจิกายน',
            12 => 'ธันวาคม'
        );

        return $month[$id];
    }

    public function get_price_product_plan($id){
        // $product_plan = Products_Plans::find($id);
         $product_plan = DB::select('SELECT * FROM products_plans WHERE products_plans_id = :id', ['id' => $id]);
         Log::info('Product Plan Information:', [
            'id' => $id,
            'product_plan' => $product_plan,
        ]);

        // if ($product_plan->original_amount != 0) {
        //     return number_format($product_plan->original_amount, 0, '.', ',');
        // }else{
        //     return number_format($product_plan->usd_price, 0, '.', ',');
        // }

        // Check if the product plan exists (the result is an array)
        if (count($product_plan) > 0) {
            $product_plan = $product_plan[0]; // Get the first record from the result array

            // Check if original_amount is not zero and return the formatted price
            if ($product_plan->original_amount != 0) {
                return number_format($product_plan->original_amount, 0, '.', ',');
            } else {
                return number_format($product_plan->usd_price, 0, '.', ',');
            }
        }
    }

    public function section_list(){
        $section_list = array(
            1 => 'แผนทริป JAPANALLPASS แนะนำ',
            2 => 'แผนทริป JAPANALLPASS ยอดนิยม',
            3 => 'แผนทริปเที่ยวรอบฟูจิ',
        );

        return $section_list;
    }

    public function couponusedcount($id)
    {
        $order = Order::where(function ($query) use ($id) {
            $query->where('coupons_id', $id)
                ->orWhereRaw("FIND_IN_SET(?, coupons_id)", [$id]);
        })->count();

        return $order;
    }

    public function get_json_select($value){
        $results = []; // สำหรับเก็บผลลัพธ์

        // แปลง JSON string เป็นอาร์เรย์
        $value = json_decode($value, true);

        // ตรวจสอบว่าการแปลง JSON สำเร็จ
        if (is_array($value)) {
            foreach ($value as $item) {
                foreach ($item as $key => $val) {
                    $results[] = [
                        'head' => $key,                     // หัวข้อ
                        'value' => implode('|', $val) . ' ' // รวมค่าด้วย | และเพิ่มช่องว่างท้าย
                    ];
                }
            }
        }

        // ส่งคืนผลลัพธ์
        // dd($results);
        return $results;
    }

    public function get_plan_json_data($value) {
        // แปลง JSON string เป็นอาร์เรย์แบบ Associative Array
        $array = json_decode($value, true);

        // ตรวจสอบความถูกต้องของ JSON
        if (is_array($array)) {
            // ใช้ implode เพื่อรวมค่าจากอาร์เรย์เข้าด้วยกันโดยใช้ '|'
            $result = implode('|', $array);

            // ส่งคืนผลลัพธ์
            return $result;
        }

    }

    public function get_thb_price_by_yen(){

        $rate_yen = CurrencyUob::find(1);
        return $rate_yen->price_thb;
    }

    public function get_name_eki_location($id)
    {
        $eki = EkiLocation::find($id);

        // ตรวจสอบว่าพบข้อมูลหรือไม่ก่อนคืนค่า
        if ($eki) {
            return $eki->eki_name; // รวมค่าเป็น string
        }

        return 'ไม่พบข้อมูล';
    }
    public function get_name_users_hotel($id)
    {
        $users_hotel = UsersHotel::find($id);

        // ตรวจสอบว่าพบข้อมูลหรือไม่ก่อนคืนค่า
        if ($users_hotel) {
            return $users_hotel->name; // รวมค่าเป็น string
        }

        return 'ไม่พบข้อมูล';
    }

    public function get_payment_hotel($id)
    {
        switch ($id) {
            case 0:
                return '<span class="text-success fw-bold">ชำระสินค้าเต็ม</span>'; // "Not yet paid"
            case 1:
                return '<span class="text-blue-500 fw-bold">ผ่อนชำระสินค้า</span>'; // "Paid"
            default:
                return '<span class="text-warning fw-bold">สถานะไม่ถูกต้อง</span>'; // "Invalid status"
        }
    }

    public function get_status_confirm_hotel($id)
    {
        switch ($id) {
            case 0:
                return '<span class="text-danger fw-bold">ยังไม่ได้ยืนยันการจองห้อง</span>'; // "Not yet paid"
            case 1:
                return '<span class="text-success fw-bold">ยืนยันการจองห้องแล้ว</span>'; // "Order confirmed"
            case 2:
                return '<span class="text-blue-500 fw-bold">ยกเลิกการจองห้องแล้ว</span>'; // "Paid"
            default:
                return '<span class="text-warning fw-bold">สถานะไม่ถูกต้อง</span>'; // "Invalid status"
        }
    }

    public function get_room_code_plan_hotel($id)
    {
        $room_code = HotelPlans::where('id', '=', $id)->first();
        return $room_code ? $room_code->room_code : '';
    }
}
