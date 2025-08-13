<?php

namespace App\Http\Controllers;

use App\Models\BasketTripPlanner;
use App\Models\CurrencyUob;
use App\Models\GlobalModel;
use App\Models\Linktivity;
use App\Models\Linktivity_cancel_policies;
use App\Models\Linktivity_plans;
use App\Models\Linktivity_plans_closed_dates;
use App\Models\Linktivity_price_information_items;
use App\Models\Linktivity_start_times;
use App\Models\LinktivityPlansStartTimes;
use App\Models\ListProducts;
use App\Models\ModelTripPlannerProductOther;
use App\Models\NTAPlans;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\OrderTraveler;
use App\Models\PoductLinktivity;
use App\Models\ProductLinktivityPriceInformationItems;
use App\Models\ProductPlanLinktivity;
use App\Models\Products;
use App\Models\Products_Plans;
use App\Models\ProductsReviewsImages;
use App\Models\ProductsReviewsVideos;
use App\Models\ProductType;
use App\Models\TourismTrip;
use App\Models\TransportTrip;
use App\Models\TripPlanner;
use App\Models\TripPlannerList;
use App\Models\TripPlannerProduct;
use App\Models\TripPlannerProductOther;
use App\Models\UsersApplications;
use App\Models\Coupons;
use Barryvdh\DomPDF\Facade\Pdf; // Ensure you're importing the PDF facade
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Mpdf\Mpdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\File;
use Illuminate\Pagination\LengthAwarePaginator;



class ApiController extends Controller
{
    private $salt1 = 'congaree';
    private $salt2 = 'veltra';
    private $api_keytest = "TcpFLiMmCI876eBr6QngOROmHOQ9-R7bJ2xwiN25oSSk_AAKaspO8tdOUo07EJoV5qBILCxQVzPva2WWgDGHlZOGWHJavl4y8YloAouHGZpkhhwC0KD0GuihUU1guu13";
    private $api_key = "6px4pashWXoPjFm4wXrX0EINmy0H9seDmiuAzWgeqAHQeO3T6HrRbYeCvSxl6Y_FD_pkpqQRK68jQevMfGtN3HFTRYkl8RNziJqY3CdusIcn53iSZYhyDktDz96tWLGw";
    private $endpointtest = "test-api.linktivity.io";
    private $endpoint = "api.linktivity.io";

    public function timestamplinktivitytest($id)
    {
        $path = '/' . $id;
        $timestamp = date("Ymd\THis\Z");

        $signature = $this->getSignature($this->endpointtest, $path, $this->api_keytest, $timestamp);

        return response()->json(['signature' => $signature, 'timestamp' => $timestamp, 'id' => $id]);
    }

    public function timestamplinktivity($id)
    {
        $path = '/' . $id;
        $timestamp = date("Ymd\THis\Z");

        $signature = $this->getSignature($this->endpoint, $path, $this->api_key, $timestamp);

        return response()->json(['signature' => $signature, 'timestamp' => $timestamp, 'id' => $id]);
    }

    private function getSignature($endpoint, $path, $api_key, $timestamp)
    {
        $k1 = hash_hmac('sha256', $timestamp, $this->salt1 . $api_key, true);
        $k2 = hash_hmac('sha256', $endpoint, $k1, true);
        $k3 = hash_hmac('sha256', $path, $k2, true);
        $k = hash_hmac('sha256', $this->salt2, $k3, true);
        return str_replace(['+', '/'], ['-', '_'], base64_encode($k));
    }

    public function get_order(Request $request)
    {
        $id = $request->order_id;

        $order = Order::find($id);
        $order->status = 2;
        $order->save();

        return response()->json(['message' => 'successfully']);
    }

    public function get_cash(Request $request)
    {
        $id = $request->order_id;

        $order = Order::find($id);
        $order->resp_code = "0000";
        $order->status = 1;
        $order->save();

        return response()->json(['message' => 'successfully']);
    }
    public function uploade_img_map(Request $request)
    {
        try {
            // ตรวจสอบว่า users_applications_id ถูกส่งมาหรือไม่
            $request->validate([
                'basket_trip_planner_id' => 'required|integer',
                'map_image' => 'required|mimes:jpeg,jpg,png,gif,webp|max:7200', // ตรวจสอบชนิดของไฟล์และขนาด
            ]);

            $basket_trip_planner_id  = $request->basket_trip_planner_id;
            $imagePath = null;

            // Retrieve the user's current profile image path
            $trip_planner = BasketTripPlanner::find($basket_trip_planner_id);
            $currentImagePath = $trip_planner->img_map;

            // Handle the file upload
            if ($request->hasFile('map_image')) {
                $image = $request->file('map_image');

                // Generate a hexadecimal name for the file
                $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                $imageNameHex = bin2hex($originalName) . '.' . $image->getClientOriginalExtension();

                // Generate directory structure
                $directoryStructure = $this->mod_dri($basket_trip_planner_id); // Using users_applications_id for directory structure
                $imageDirectory = public_path('images/map_img_trip_planner/' . $directoryStructure);

                // Create the directory if it doesn't exist
                if (!is_dir($imageDirectory)) {
                    mkdir($imageDirectory, 0777, true);
                }

                // Delete the old image if it exists
                if ($currentImagePath && file_exists(public_path($currentImagePath))) {
                    unlink(public_path($currentImagePath));
                }

                // Move the image to the generated directory
                $image->move($imageDirectory, $imageNameHex);
                $imagePath = '/images/map_img_trip_planner/' . $directoryStructure . '/' . $imageNameHex;

                // Update user's profile image path in the database
                $trip_planner->map_image = $imagePath;
                $trip_planner->save();
            }

            return response()->json(['message' => 'successfully', 'path' => $imagePath]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function uploade_img_profile(Request $request)
    {
        try {
            // ตรวจสอบว่า users_applications_id ถูกส่งมาหรือไม่
            $request->validate([
                'users_applications_id' => 'required|integer',
                'profile_image' => 'required|mimes:jpeg,jpg,png,gif,webp|max:5120', // ตรวจสอบชนิดของไฟล์และขนาด
            ]);

            $users_applications_id = $request->users_applications_id;
            $imagePath = null;

            // Retrieve the user's current profile image path
            $users_applications = UsersApplications::find($users_applications_id);
            $currentImagePath = $users_applications->image;

            // Handle the file upload
            if ($request->hasFile('profile_image')) {
                $image = $request->file('profile_image');

                // Generate a hexadecimal name for the file
                $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                $imageNameHex = bin2hex($originalName) . '.' . $image->getClientOriginalExtension();

                // Generate directory structure
                $directoryStructure = $this->mod_dri($users_applications_id); // Using users_applications_id for directory structure
                $imageDirectory = public_path('images/user_profile/' . $directoryStructure);

                // Create the directory if it doesn't exist
                if (!is_dir($imageDirectory)) {
                    mkdir($imageDirectory, 0777, true);
                }

                // Delete the old image if it exists
                if ($currentImagePath && file_exists(public_path($currentImagePath))) {
                    unlink(public_path($currentImagePath));
                }

                // Move the image to the generated directory
                $image->move($imageDirectory, $imageNameHex);
                $imagePath = '/images/user_profile/' . $directoryStructure . '/' . $imageNameHex;

                // Update user's profile image path in the database
                $users_applications->image = $imagePath;
                $users_applications->save();
            }

            return response()->json(['message' => 'successfully', 'path' => $imagePath]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function uploade_img_products_reviews(Request $request)
    {
        try {
            // ตรวจสอบว่า users_applications_id ถูกส่งมาหรือไม่
            $request->validate([
                'products_reviews_id' => 'required|integer',
                'image' => 'required|mimes:jpeg,jpg,png,gif,webp|max:5120', // ตรวจสอบชนิดของไฟล์และขนาด
            ]);

            $products_reviews_id = $request->products_reviews_id;
            $imagePath = null;

            // Retrieve the user's current profile image path
            // $products_reviews_image = ProductsReviewsImages::find($products_reviews_id);
            // $currentImagePath = $products_reviews_image->image;

            // Handle the file upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');

                // Generate a hexadecimal name for the file
                $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                $imageNameHex = bin2hex($originalName) . '.' . $image->getClientOriginalExtension();

                // Generate directory structure
                $directoryStructure = $this->mod_dri($products_reviews_id); // Using users_applications_id for directory structure
                $imageDirectory = public_path('images/products_reviews/' . $directoryStructure);

                // Create the directory if it doesn't exist
                if (!is_dir($imageDirectory)) {
                    mkdir($imageDirectory, 0777, true);
                }

                // // Delete the old image if it exists
                // if ($currentImagePath && file_exists(public_path($currentImagePath))) {
                //     unlink(public_path($currentImagePath));
                // }

                // Move the image to the generated directory
                $image->move($imageDirectory, $imageNameHex);
                $imagePath = '/images/products_reviews/' . $directoryStructure . '/' . $imageNameHex;

                // Update user's profile image path in the database
                $insert = new ProductsReviewsImages();
                $insert->products_reviews_id = $products_reviews_id;
                $insert->image = $imagePath;
                $insert->save();
            }

            return response()->json(['message' => 'successfully', 'path' => $imagePath]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }

    public function upload_video_products_reviews(Request $request)
    {
        try {
            // Validate that products_reviews_id is provided and the video file is correct
            $request->validate([
                'products_reviews_id' => 'required|integer',
                'video' => 'required|mimes:mp4,mov,avi,mkv,webm|max:20480', // Checking for video formats and size (max: 20MB)
            ]);

            $products_reviews_id = $request->products_reviews_id;
            $videoPath = null;

            // Handle the file upload
            if ($request->hasFile('video')) {
                $video = $request->file('video');

                // Generate a hexadecimal name for the file
                $originalName = pathinfo($video->getClientOriginalName(), PATHINFO_FILENAME);
                $videoNameHex = bin2hex($originalName) . '.' . $video->getClientOriginalExtension();

                // Generate directory structure
                $directoryStructure = $this->mod_dri($products_reviews_id); // Using products_reviews_id for directory structure
                $videoDirectory = public_path('videos/products_reviews/' . $directoryStructure);

                // Create the directory if it doesn't exist
                if (!is_dir($videoDirectory)) {
                    mkdir($videoDirectory, 0777, true);
                }

                // Move the video to the generated directory
                $video->move($videoDirectory, $videoNameHex);
                $videoPath = '/videos/products_reviews/' . $directoryStructure . '/' . $videoNameHex;

                // Save the video path in the database
                $insert = new ProductsReviewsVideos();  // You may want to rename this model to ProductsReviewsMedia for consistency
                $insert->products_reviews_id = $products_reviews_id;
                $insert->video = $videoPath;  // Save the path of the video
                $insert->save();
            }

            return response()->json(['message' => 'Video uploaded successfully', 'path' => $videoPath]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred', 'error' => $e->getMessage()], 500);
        }
    }


    public  function mod_dri($num_id)
    {
        $sub1 = $num_id % 16;
        $sub1_hex = sprintf("%02s", dechex($sub1));
        $sub2 = $num_id % 4096;
        $sub2_hex = sprintf("%03s", dechex($sub2));
        $sub3_hex = sprintf("%06s", dechex($num_id));
        $structure = strtoupper($sub1_hex) . "/" . strtoupper($sub2_hex) . "/" . strtoupper($sub3_hex);
        return $structure;
    }

    public function test() {}

    public function getproductplan($id)
    {
        $product = Products::find($id);

        // Check if product exists
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        if ($product->source !== "jtr") {
            $plan = Products_Plans::where('products_id', $id)
                ->select('products_plans_id')
                ->selectRaw('CONCAT(day, " ", name) as nameplan')
                ->get();
            return response()->json($plan);
        } elseif ($product->source == "jtr") {
            $plan[] = [
                'products_plans_id' => "jtr",
                'nameplan' => "jtr",
            ];
            return response()->json($plan);
        } else {
            return response()->json(['message' => 'No data'], 500);
        }
    }

    public function getQrCodetourism_trip($id)
    {
        // Fetch the tourism trip by ID
        $tourism_trip = TourismTrip::find($id);

        // Check if the tourism trip is found
        if (!$tourism_trip) {
            return response()->json(['error' => 'Tourism trip not found'], 404);
        }

        // Generate the QR code in SVG format (doesn't need Imagick)
        $qrCodeData = 'tourism_trip_id=' . $tourism_trip->tourism_trip_id .
            ', latitude=' . $tourism_trip->latitude .
            ', longitude=' . $tourism_trip->longitude;

        $qrCode = QrCode::format('svg')->size(300)->generate($qrCodeData);

        // Define the file name for the QR code
        $fileName = 'qrcode_' . $id . '.svg';

        // Store the QR code in a temporary file
        $filePath = storage_path('app/public/' . $fileName);
        file_put_contents($filePath, $qrCode);

        // Return the QR code as a downloadable SVG file
        return response()->download($filePath, $fileName, ['Content-Type' => 'image/svg+xml'])->deleteFileAfterSend(true);
    }

    public function getQrCodeCoupon($id)
    {
        // Fetch the tourism trip by ID
        $coupon = Coupons::find($id);
        // echo $coupon;
        // Check if the tourism trip is found
        if (!$coupon) {
            return response()->json(['error' => 'Tourism trip not found'], 404);
        }

        // Generate the QR code in SVG format (doesn't need Imagick)
        $qrCodeData = 'id=' . $coupon->coupons_id .
            ', coupon_name=' . $coupon->coupon_name;

            $qrCode = QrCode::format('svg')
            ->size(300)               // ขนาดของ QR Code
            ->margin(2)               // ระยะขอบรอบ ๆ QR Code
            ->color(0, 0, 0)          // สี QR Code เป็นสีดำ
            ->backgroundColor(255, 255, 255)  // พื้นหลังเป็นสีขาว
            ->generate($qrCodeData);

        // Define the file name for the QR code
        $fileName = 'qrcode_' . $coupon->coupons_id . '_' . $coupon->coupon_name . '.svg';

        // Store the QR code in a temporary file
        $filePath = storage_path('app/public/' . $fileName);
        file_put_contents($filePath, $qrCode);

        // Return the QR code as a downloadable SVG file
        return response()->download($filePath, $fileName, ['Content-Type' => 'image/svg+xml'])->deleteFileAfterSend(true);
    }

    public function generatePDF($id)
    {
        //ค้นหา trip planner โดยใช้ id ที่รับเข้ามา
        $trip_planner = TripPlanner::find($id);
        $number = $trip_planner->number_child + $trip_planner->number_adult;
        $currency_uob = CurrencyUob::find(1);

        $trip_planner_product = TripPlannerProduct::join('products', 'products.products_id', '=', 'trip_planner_product.products_id')
            ->where('trip_planner_product.trip_planner_id', $trip_planner->trip_planner_id)->get();

        $trip_planner_product_other = TripPlannerProductOther::join('products', 'products.products_id', '=', 'trip_planner_product_other.products_id')
            ->where('trip_planner_product_other.trip_planner_id', $trip_planner->trip_planner_id)->get();
        // dd($trip_planner_product_other);

        // สร้าง URL ของรูปภาพแบบไดนามิก
        $image_url = 'https://api.japanallpass.com/images2/' . $trip_planner->map_image;

        $trip_planner_list = TripPlannerList::join('trip_planner_list_detail', 'trip_planner_list_detail.trip_planner_list_id', '=', 'trip_planner_list.trip_planner_list_id')
            ->join('province_trip', 'province_trip.province_trip_id', '=', 'trip_planner_list.province_trip_id')
            ->where('trip_planner_list.trip_planner_id', $trip_planner->trip_planner_id)
            ->get();

        $trip_planner_by_day = [];
        $tourism_trip_list = [];

        foreach ($trip_planner_list as $item) {
            $day = $item->day;  // Use the $item object from the list

            // Initialize the day array if it doesn't exist yet
            if (!isset($trip_planner_by_day[$day])) {
                $trip_planner_by_day[$day] = [];
            }

            // Add the tourism or transport trip details to the day
            if (!empty($item['tourism_trip_id'])) {
                $tourism_trip = TourismTrip::find($item['tourism_trip_id']);
                $tourism_trip_list[] = $tourism_trip;
                $trip_planner_by_day[$day][] = array(
                    "province_trip_name" => $item['province_trip_name'],
                    "start_time" => $item['tourism_trip_start_time'],
                    "end_time" => $item['tourism_trip_end_time'],
                    "name" => $tourism_trip->tourism_name,
                    "img" => $tourism_trip->image_path_450,  // The entire TourismTrip data
                    "type" => 'tourism',  // Include a type to differentiate between tourism and transport
                );
            } elseif (!empty($item['transport_trip_id'])) {
                $transport_trip = TransportTrip::find($item['transport_trip_id']);
                $trip_planner_by_day[$day][] = array(
                    "province_trip_name" => $item['province_trip_name'],
                    "start_time" => $item['transport_trip_start_time'],
                    "end_time" => $item['transport_trip_end_time'],
                    "name" => $transport_trip->name,
                    "img" => "",
                    "type" => 'transport',  // Include a type to differentiate between tourism and transport
                );
            }
        }


        foreach ($trip_planner_by_day as $day => &$items) {
            usort($items, function ($a, $b) {
                return strtotime($a['start_time']) - strtotime($b['start_time']);
            });
        }

        // dd($tourism_trip_list);

        // ตั้งค่าฟอนต์ภาษาไทยใน mpdf
        $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        // กำหนดฟอนต์ภาษาไทยที่เพิ่มเอง
        $mpdf = new \Mpdf\Mpdf([
            'fontDir' => array_merge((new \Mpdf\Config\ConfigVariables())->getDefaults()['fontDir'], [
                base_path('public/fonts'), // ใช้ base_path เพื่อสร้างเส้นทางสัมบูรณ์
            ]),
            'fontdata' => $fontData + [
                'thsarabun' => [
                    'R' => 'THSarabunNew.ttf',
                    'B' => 'THSarabunNew-Bold.ttf',
                    'I' => 'THSarabunNew-Italic.ttf',
                    'BI' => 'THSarabunNew-BoldItalic.ttf',
                ]
            ],
            'default_font' => 'thsarabun'
        ]);

        // Set a text watermark
        // $mpdf->SetWatermarkImage(
        //     public_path('images/BG-01.jpg'), // Path to your watermark image
        //     0.2,  // Alpha transparency (0.2 makes it semi-transparent)
        //     [210, 297], // Width and height in mm (A4 size as an example, adjust to your needs)
        //     'F' // 'P' for full-page fitting or 'F' to fit the page content
        // );
        // $mpdf->showWatermarkImage = true;  // Display the watermark image
        // $mpdf->watermarkImgAlpha = 0.1;  // Adjust transparency of the watermark image
        // $mpdf->watermarkImgBehind = true;  // Show the watermark image behind the content


        // ดึงข้อมูลจาก Blade template พร้อมส่งข้อมูล $trip_planner และ $image_url เข้าไป
        $htmlContent = view('pdf-template', compact('trip_planner', 'image_url', 'trip_planner_by_day','number','tourism_trip_list','currency_uob','trip_planner_product','trip_planner_product_other'))->render();

        // สร้าง PDF จากเนื้อหา HTML
        $mpdf->WriteHTML($htmlContent);
        $mpdf->Output('trip_planner.pdf', \Mpdf\Output\Destination::DOWNLOAD);

        $mpdf->Output();

        // Define the file path within the public directory
        // $filePath = public_path('file/Binder1.pdf');

        // // Check if the file exists
        // if (file_exists($filePath)) {
        //     // Return the file for download
        //     return response()->download($filePath, 'Binder1.pdf');
        // } else {
        //     // Handle the case when the file does not exist
        //     return response()->json(['error' => 'File not found.'], 404);
        // }
    }

    public function gallery(Request $request)
    {
        $path = public_path('images/image_gallery'); // กำหนด path ไปยังโฟลเดอร์ที่เก็บรูป
        $files = File::allFiles($path); // ดึงไฟล์ทั้งหมดในโฟลเดอร์
        $images = [];
        $CKEditor = $request->input('CKEditor'); // ตรวจสอบว่ามีการเรียกใช้ CKEditor หรือไม่
        $CKEditorFuncNum = $request->input('CKEditorFuncNum'); // ตรวจสอบว่ามีการเรียกใช้ CKEditorFuncNum หรือไม่
        $langCode = $request->input('langCode'); // ตรวจสอบว่ามีการเรียกใช้ langCode หรือไม่


        // เรียงลำดับไฟล์ตามเวลาการแก้ไขล่าสุด (ใหม่ไปเก่า)
        usort($files, function ($a, $b) {
            return $b->getMTime() - $a->getMTime(); // เอาไฟล์ที่มีเวลาแก้ไขล่าสุดมาไว้ด้านบน
        });

        foreach ($files as $file) {
            // สร้าง URL ที่ถูกต้อง โดยเพิ่ม '/' หลังโฟลเดอร์ 'image_gallery'
            $images[] = asset('images/image_gallery/' . $file->getFilename());
        }

        // ตั้งค่าหน้าและจำนวนรายการต่อหน้า
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 50; // จำนวนรายการต่อหน้า
        $currentItems = array_slice($images, ($currentPage - 1) * $perPage, $perPage);
        $paginatedImages = new LengthAwarePaginator($currentItems, count($images), $perPage);
        $paginatedImages->setPath(request()->url()); // ตั้งค่า path ให้ถูกต้องสำหรับ pagination links

        // ส่งข้อมูลไปที่ view
        return view('api.gallery', compact('paginatedImages', 'CKEditor', 'CKEditorFuncNum', 'langCode'));
    }
}
