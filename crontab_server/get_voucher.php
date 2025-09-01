<?php
class OrderProcessor
{
    // private $servername = "10.100.100.100";
    private $servername = "192.168.100.100";
    private $username = "nooxs";
    private $password = "9042thas";
    private $database = "nooxs_new";

    // private $servername = "localhost";
    // private $username = "root";
    // private $password = "";
    // private $database = "nooxss";

    private $salt1 = 'congaree';
    private $salt2 = 'veltra';
    private $api_key = "6px4pashWXoPjFm4wXrX0EINmy0H9seDmiuAzWgeqAHQeO3T6HrRbYeCvSxl6Y_FD_pkpqQRK68jQevMfGtN3HFTRYkl8RNziJqY3CdusIcn53iSZYhyDktDz96tWLGw";
    private $endpoint = "api.linktivity.io";
    private $conn;

    public function __construct()
    {
        try {
            $this->conn = new PDO("mysql:host=$this->servername;dbname=$this->database", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo "Connected successfully" . "\n";
        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }
    }

    public function fetchOrders()
    {
        $order = $this->conn->query("SELECT * FROM `order` WHERE status = 2 AND status_pro = 1");
        return $order->fetchAll(PDO::FETCH_ASSOC);
    }

    public function order_product($order_id)
    {
        $order_product = $this->conn->query("SELECT * FROM `order_product` WHERE order_id = $order_id");
        return $order_product->fetchAll(PDO::FETCH_ASSOC);
    }

    public function order_traveler($order_id)
    {
        $order_traveler = $this->conn->query("SELECT * FROM `order_traveler` WHERE order_id = $order_id");
        return $order_traveler->fetchAll(PDO::FETCH_ASSOC);
    }

    public function products($order_id)
    {
        $order_traveler = $this->conn->query("SELECT * FROM `products` WHERE products_id = $order_id");
        return $order_traveler->fetchAll(PDO::FETCH_ASSOC);
    }

    public function products_plans($products_plans_id)
    {
        $products_plans = $this->conn->query("SELECT * FROM `products_plans` WHERE products_plans_id = $products_plans_id");
        return $products_plans->fetchAll(PDO::FETCH_ASSOC);
    }

    private function updateOrderStatus($order_id, $status)
    {
        $stmt = $this->conn->prepare("UPDATE `order` SET status = :status WHERE order_id = :order_id");
        $stmt->execute([
            'status' => $status,
            'order_id' => $order_id,
        ]);
    }

    //Notification สำหรับแจ้งเตือน Log Error
    public function sendMessageNotiErrorLog($number_order, $topic, $message)
    {
        $url = "https://api.japanallpass.com/api/order/noti_error_order"; // API URL

        // ข้อมูลที่จะส่งใน body
        $postData = [
            "number_order" => $number_order,
            "topic" => $topic,
            "message" => $message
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

    public function processOrders()
    {
        $orders = $this->fetchOrders();
        foreach ($orders as $row) {
            $order_id = $row['order_id'];
            $number_order = $row['number_order'];

            $order_travelers = $this->order_traveler($order_id);
            $errorOccurred = false;

            foreach ($order_travelers as $traveler) {
                $products = $this->products($traveler['products_id']);
                $products_plans = $this->products_plans($traveler['products_plans_id']);

                if ($traveler['status_download'] != 1) {
                    try {
                        if (isset($products[0]) && $products[0]['source'] == "linktivity") {
                            if ($products[0]['type_form_linktivity'] == 3) {
                                $curl = curl_init();

                                curl_setopt_array($curl, array(
                                    CURLOPT_URL => 'https://api.japanallpass.com/api/productlinktivity/check_can_be_booking_independ',
                                    CURLOPT_RETURNTRANSFER => true,
                                    CURLOPT_ENCODING => '',
                                    CURLOPT_MAXREDIRS => 10,
                                    CURLOPT_TIMEOUT => 0,
                                    CURLOPT_FOLLOWLOCATION => true,
                                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                    CURLOPT_CUSTOMREQUEST => 'POST',
                                    CURLOPT_POSTFIELDS => json_encode(array(
                                        "products_plans_id" => $traveler['products_plans_id']
                                    )),
                                    CURLOPT_HTTPHEADER => array(
                                        'Content-Type: application/json'
                                    ),
                                ));

                                $response = curl_exec($curl);

                                curl_close($curl);

                                $response_data = json_decode($response, true);

                                if (isset($response_data['status'])) {
                                    if ($response_data['status'] == 1) {
                                        $this->linktivity_form_pack($row, $traveler, $products[0], $products_plans[0]);
                                    } else {
                                        $this->linktivity_form1($row, $products[0], $traveler, $products_plans[0]);
                                    }
                                } else {
                                    echo "Status key not found in response.";
                                    $errorOccurred = true;
                                    break;
                                }
                            }

                            if ($products[0]['type_form_linktivity'] == 5) {
                                $this->linktivity_form2($row, $traveler, $products[0], $products_plans[0]);
                            }

                            if ($products[0]['type_form_linktivity'] == 6) {
                                $this->linktivity_form3($row, $traveler, $products[0], $products_plans[0]);
                            }
                            if ($products[0]['type_form_linktivity'] == 4) {
                                $this->linktivity_form4($row, $traveler, $products[0], $products_plans[0]);
                            }

                            if ($products[0]['type_form_linktivity'] == 7) {
                                $this->linktivity_form5($row, $traveler, $products[0], $products_plans[0]);
                            }
                        }

                        if (isset($products[0]) && $products[0]['source'] == "nta") {
                            $this->nta_form($row, $products[0], $traveler, $products_plans[0]);
                        }

                        if (isset($products[0]) && $products[0]['source'] == "jtr") {
                            $this->jtrform($row, $products[0], $traveler, $products_plans[0]);
                        }
                        if (isset($products[0]) && $products[0]['source'] == "airalo") {
                            $this->airaloForm($row, $products[0], $traveler, $products_plans[0]);
                        }
                        if (isset($products[0]) && $products[0]['source'] == "vacay" && $traveler['status_qrcode'] == 0) {
                            $this->vacayForm($row, $products[0], $traveler, $products_plans[0]);
                        }
						if (isset($products[0]) && $products[0]['source'] == "hotel_hokuto") {
                            $this->hotelsForm($row, $products[0], $traveler, $products_plans[0]);
                        }
                    } catch (Exception $e) {
                        echo "Error processing traveler ID " . $traveler['order_traveler_id'] . ": " . $e->getMessage() . "<br>";
                        $this->sendMessageNotiErrorLog($number_order, "การซื้อตั๋วในออเดอร์ผิดพลาด ที่ traveler ID " . $traveler['order_traveler_id'] . " ไม่สามารถซื้อตั๋วจาก Partner ได้", $e->getMessage());
                        $errorOccurred = true;
                        break;
                    }
                }
            }

            if (!$errorOccurred) {
                $stmt = $this->conn->query("SELECT * FROM `order_traveler` WHERE order_id = $order_id AND status_download = 0");
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (!$rows) {
                    // No records found with status_download = 0, update the order status
                    $this->updateOrderStatus($order_id, 4);
                    echo "Order ID " . $order_id . " has been updated to status 4.<br>";
                } else {
                    // Fetch related order_product_id with status_download = 1
                    $stmt2 = $this->conn->query("SELECT order_product_id FROM `order_product` WHERE order_id = $order_id AND status_download = 1");
                    $rows2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);

                    if ($rows2) {
                        // Prepare the list of order_product_id to exclude from the next query
                        $orderProductIds = array_column($rows2, 'order_product_id');
                        $inClause = implode(',', $orderProductIds);

                        // Modify the query to exclude the order_product_id found in $rows2
                        $stmt = $this->conn->query("SELECT * FROM `order_traveler` WHERE order_id = $order_id AND status_download = 0 AND order_product_id NOT IN ($inClause)");
                        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if (!$rows) {
                            $this->updateOrderStatus($order_id, 4);
                            echo "Order ID " . $order_id . " has been updated to status 4.<br>";
                        }
                    }
                }
            }
        }
    }

    public function nta_form($order, $product, $traveler, $products_plans)
    {

        $this->generateNtaData($order, $product, $traveler, $products_plans);
    }

    private function generateNtaData($order, $product, $traveler, $products_plans)
    {
        $currency_uob = $this->conn->query("SELECT * FROM `currency_uob` ");
        $currency_uob = $currency_uob->fetchAll(PDO::FETCH_ASSOC);

        if (empty($currency_uob)) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ generateNtaData", "No exchange rate data found.");
        }

        $rates = $currency_uob[0]['price_thb'];
        $sumrate = $products_plans['original_amount'] * $rates;
        $sumrate = number_format($sumrate, 2, '.', '');

        $nta_plans_id = $products_plans['nta_plans_id'];
        $nta_plans = $this->getNtaPlans($nta_plans_id);

        if (empty($nta_plans)) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ generateNtaData", "No NTA plans found for ID: $nta_plans_id.");
            return;
        }

        $type_nta = null;
        if ($product['type_form_linktivity'] == 8 || $product['type_form_linktivity'] == 21) {
            $type_nta = "E Ticket";
        }
        if ($product['type_form_linktivity'] == 10) {
            $type_nta = "Voucher";
            // อัพเดทสถานะ status_voucher เป็น 1 ในตาราง order สำหรับ order นี้
            $stmt = $this->conn->prepare("UPDATE `order` SET status_voucher = :status_voucher WHERE order_id = :order_id ");
            $stmt->execute([
                'status_voucher' => 1,
                'order_id' => $order['order_id'],
            ]);
        }

        $sex = strpos($traveler['type'], "ผู้ใหญ่") !== false ? "ADULT" : "CHILD";
        if ($traveler['products_id'] == 368) {
            $data = '<REQUEST>
                <TICKET>
                    <SERIAL_NO>' . $order['number_order'] . '</SERIAL_NO>
                    <TICKET_KIND_NO>' . $nta_plans[0]['id_index'] . '</TICKET_KIND_NO>
                    <DAYS>' . $nta_plans[0]['days'] . '</DAYS>
                    <GREEN_FLG>1</GREEN_FLG>
                    <AMOUNT_LOCAL>' . $sumrate . '</AMOUNT_LOCAL>
                    <MONEY_UNIT>THB</MONEY_UNIT>
                    <SEX>' . $sex . '</SEX>
                    <FIRST_NAME>' . $traveler['firstname'] . " " . $traveler['lastname'] . '</FIRST_NAME>
                    <JP_FLG>0</JP_FLG>
                    <ORDER_NO>' . $order['number_order'] . '</ORDER_NO>
                </TICKET>
            </REQUEST>';

        } else {
            if ($product['type_form_linktivity'] == 21) {
                $data = '<REQUEST>
                    <TICKET>
                        <SERIAL_NO>' . $order['number_order'] . '</SERIAL_NO>
                        <TICKET_KIND_NO>' . $nta_plans[0]['id_index'] . '</TICKET_KIND_NO>
                        <DAYS>' . $nta_plans[0]['days'] . '</DAYS>
                        <GREEN_FLG>0</GREEN_FLG>
                        <AMOUNT_LOCAL>' . $sumrate . '</AMOUNT_LOCAL>
                        <MONEY_UNIT>THB</MONEY_UNIT>
                        <SEX>' . $sex . '</SEX>
                        <FIRST_NAME>null null</FIRST_NAME>
                        <JP_FLG>0</JP_FLG>
                        <ORDER_NO>' . $order['number_order'] . '</ORDER_NO>
                    </TICKET>
                </REQUEST>';

            } else {
                $data = '<REQUEST>
                    <TICKET>
                        <SERIAL_NO>' . $order['number_order'] . '</SERIAL_NO>
                        <TICKET_KIND_NO>' . $nta_plans[0]['id_index'] . '</TICKET_KIND_NO>
                        <DAYS>' . $nta_plans[0]['days'] . '</DAYS>
                        <GREEN_FLG>0</GREEN_FLG>
                        <AMOUNT_LOCAL>' . $sumrate . '</AMOUNT_LOCAL>
                        <MONEY_UNIT>THB</MONEY_UNIT>
                        <SEX>' . $sex . '</SEX>
                        <FIRST_NAME>' . $traveler['firstname'] . " " . $traveler['lastname'] . '</FIRST_NAME>
                        <JP_FLG>0</JP_FLG>
                        <ORDER_NO>' . $order['number_order'] . '</ORDER_NO>
                    </TICKET>
                </REQUEST>';

            }

        }


        $url = 'https://jrpass.nta.co.jp/upload_ticket.aspx';
        $postData = [
            'LOGIN_ID' => 'account@japanallpass.com',
            'PASSWORD' => 'Jap9292!',
            'DATA' => $data,
        ];

        // $url = 'https://jrpass9.nta.co.jp/upload_ticket.aspx';
        // $postData = [
        //     'LOGIN_ID' => 'pattarapon_wic@jobbkk.co.th',
        //     'PASSWORD' => 'Nooxs12345',
        //     'DATA' => $data,
        // ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded',
            'Cookie: ASP.NET_SessionId=44pg21yu2uc05pzlbcg5ep1c'
        ]);

        $result = curl_exec($ch);
        curl_close($ch);

        if ($result !== false) {
            $responseData = simplexml_load_string($result);

            if (!$responseData) {
                $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ generateNtaData", "Invalid XML response from NTA API.");
            }

            $jsonResponse = json_encode($responseData);
            $arrayResponse = json_decode($jsonResponse, true);



            $ntaTicketNo = null;

            if (isset($arrayResponse['TICKET']['NTA_TICKET_NO'])) {
                $ntaTicketNo = $arrayResponse['TICKET']['NTA_TICKET_NO'];
            } elseif (isset($arrayResponse['TICKET'][0]) && is_array($arrayResponse['TICKET'])) {
                foreach ($arrayResponse['TICKET'] as $ticket) {
                    if (isset($ticket['NTA_TICKET_NO'])) {
                        $ntaTicketNo = $ticket['NTA_TICKET_NO'];
                        break;
                    }
                }
            }

            if ($ntaTicketNo != null) {
                $this->updateOrderTraveler($traveler['order_traveler_id'], $ntaTicketNo, $type_nta);

                $no_jp = substr($order['number_order'], 2);
                $numId = $this->mod_dri((int) $no_jp);

                $this->downloadNtaTicket($ntaTicketNo, $numId, $traveler['order_traveler_id'], $type_nta, $traveler, $product);
            }
        } else {
            echo "Error in NTA request.";
        }

        if ($result === false || empty($result)) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ generateNtaData", "Failed to fetch response from NTA API.");
        }

        return $data;
    }

    private function updateOrderTraveler($order_traveler_id, $nta_ticket_no, $type_nta)
    {
        $stmt = $this->conn->prepare("UPDATE `order_traveler` SET nta_ticket_no = :nta_ticket_no, type_nta = :type_nta WHERE order_traveler_id = :order_traveler_id");
        $stmt->execute([
            'nta_ticket_no' => $nta_ticket_no,
            'type_nta' => $type_nta,
            'order_traveler_id' => $order_traveler_id,
        ]);
    }

    private function getNtaPlans($nta_plans_id)
    {
        $nta_plans = $this->conn->query("SELECT * FROM `nta_plans` WHERE nta_plans_id = $nta_plans_id");
        return $nta_plans->fetchAll(PDO::FETCH_ASSOC);
    }

    public function downloadNtaTicket($nta_ticket_no, $number_order, $order_traveler_id, $type_nta, $traveler, $product)
    {
        $url = 'https://jrpass.nta.co.jp/download_ticket.aspx';
        $data = [
            'LOGIN_ID' => 'account@japanallpass.com',
            'PASSWORD' => 'Jap9292!',
            'DATA' => "<REQUEST>\n    <TICKET>\n        <NTA_TICKET_NO>$nta_ticket_no</NTA_TICKET_NO>\n    </TICKET>\n</REQUEST>"
        ];

        $ch = curl_init();

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded'
        ]);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 10); // Optional: set maximum number of redirections
        curl_setopt($ch, CURLOPT_TIMEOUT, 30); // Optional: set timeout for the request

        // Execute the request and capture the response
        $response = curl_exec($ch);

        if ($response === FALSE) {
            echo "Error downloading the ticket: " . curl_error($ch);
        } else {
            $baseDownloadPath = '/home/vhost/nooxs/api/fileall/' . $number_order;

            if ($type_nta == "E Ticket") {
                $downloadPath = $baseDownloadPath . '/' . "e_ticket_" . $traveler['order_traveler_id'];
                if (!is_dir($downloadPath)) {
                    mkdir($downloadPath, 0777, true);
                }

                $filePath = $downloadPath . "/" . $traveler['firstname'] . "_" . $traveler['lastname'] . "_" . $product['code_products'] . ".pdf";
            } elseif ($type_nta == "Voucher") {
                $downloadPath = $baseDownloadPath . '/' . "voucher_" . $traveler['order_traveler_id'];
                if (!is_dir($downloadPath)) {
                    mkdir($downloadPath, 0777, true);
                }

                $filePath = $downloadPath . "/" . $traveler['firstname'] . "_" . $traveler['lastname'] . "_" . $product['code_products'] . ".pdf";
            } else {
                echo "Invalid type_nta specified.";
                curl_close($ch);
                return;
            }

            file_put_contents($filePath, $response);
            $this->updatestatus_downloadOrderTraveler($order_traveler_id, $filePath);

            echo "Downloaded NTA $type_nta to: " . $filePath . "<br>";
        }

        // Close the cURL session
        curl_close($ch);
    }


    private function updatestatus_downloadOrderTraveler($order_traveler_id, $filePath)
    {
        // Set timezone to Thailand
        date_default_timezone_set('Asia/Bangkok');

        $stmt = $this->conn->prepare("UPDATE `order_traveler` SET status_download = :status_download, path_vouher = :path_vouher, updated_at = :updated_at WHERE order_traveler_id = :order_traveler_id");
        $stmt->execute([
            'status_download' => 1,
            'order_traveler_id' => $order_traveler_id,
            'path_vouher' => $filePath,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function timestamplinktivitytest($id)
    {
        $path = '/' . $id;
        $timestamp = date("Ymd\THis\Z");

        $signature = $this->getSignature($this->endpoint, $path, $this->api_key, $timestamp);

        return json_encode(['signature' => $signature, 'timestamp' => $timestamp, 'id' => $id]);
    }

    public function timestamplinktivity($id)
    {
        $path = '/' . $id;
        $timestamp = date("Ymd\THis\Z");

        $signature = $this->getSignature($this->endpoint, $path, $this->api_key, $timestamp);

        return json_encode(['signature' => $signature, 'timestamp' => $timestamp, 'id' => $id]);
    }

    private function getSignature($endpoint, $path, $api_key, $timestamp)
    {
        $k1 = hash_hmac('sha256', $timestamp, $this->salt1 . $api_key, true);
        $k2 = hash_hmac('sha256', $endpoint, $k1, true);
        $k3 = hash_hmac('sha256', $path, $k2, true);
        $k = hash_hmac('sha256', $this->salt2, $k3, true);
        return str_replace(['+', '/'], ['-', '_'], base64_encode($k));
    }

    private function linktivity_form1($order, $product, $traveler, $products_plans)
    {
        $response = $this->timestamplinktivitytest("v1/start-booking");
        $data = json_decode($response, true);

        if (!$data || !isset($data['signature'], $data['timestamp'])) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form1", "Invalid response from Linktivity API.");
        }

        $signature = $data['signature'];
        $timestamp = $data['timestamp'];

        $linktivity_price_information_items_stmt = $this->conn->query("SELECT * FROM `linktivity_price_information_items` WHERE linktivity_plans_id = " . $products_plans['linktivity_plans_id']);
        $linktivity_price_information_items = $linktivity_price_information_items_stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($linktivity_price_information_items)) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form1", "No pricing information found for plan ID: {$products_plans['linktivity_plans_id']}");
        }

        $plan_start_time_id = $linktivity_price_information_items[0]['start_times_id'];


        $linktivity_plans = $this->conn->query("SELECT * FROM `linktivity_plans` WHERE linktivity_plans_id  = " . $products_plans['linktivity_plans_id']);
        $linktivity_plans = $linktivity_plans->fetchAll(PDO::FETCH_ASSOC);

        $required_fields_upon_booking = $linktivity_price_information_items[0]['required_fields_upon_booking'];

        $id = null;

        foreach ($linktivity_price_information_items as $item) {
            if (stripos($item['name'], $products_plans['name']) !== false) {
                $id = $item['id'];
            }

            if (stripos($item['name'], $products_plans['name']) !== false) {
                $id = $item['id'];
            }
        }

        if (!$id) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form1", "No matching unit ID found.");
        }

        if ($required_fields_upon_booking == 1) {
            $data = [
                "language_code" => "EN",
                "activity_id" => $product['id_api'],
                "plan_id" => $linktivity_plans[0]['id'],
                "plan_start_time_id" => $plan_start_time_id,
                "agent_booking_id" => "JAPAN ALL PASS",
                "plan_unit_items" => [
                    [
                        "id" => $id,
                        "count" => 1
                    ],
                ],
                "display_currency_code" => "JPY",
                "participant_first_name" => "JAPAN",
                "participant_last_name" => "ALL PASS",
                "participant_email_address" => "japanallpass.ticket@gmail.com",
                "destination_tel" => "0828289988",
                "extended_participant_fields" => [
                    [
                        "unit_id" => $id,
                        "passport_first_name" => $traveler['firstname'],
                        "passport_last_name" => $traveler['lastname']
                    ]
                ]

            ];
        } else {

            $data = [
                "language_code" => "EN",
                "activity_id" => $product['id_api'],
                "plan_id" => $linktivity_plans[0]['id'],
                "plan_start_time_id" => $plan_start_time_id,
                "agent_booking_id" => "JAPAN ALL PASS",
                "plan_unit_items" => [
                    [
                        "id" => $id,
                        "count" => 1
                    ],
                ],
                "display_currency_code" => "JPY",
                "participant_first_name" => "JAPAN",
                "participant_last_name" => "ALL PASS",
                "participant_email_address" => "japanallpass.ticket@gmail.com",
                "destination_tel" => "0828289988",
                "per_participants_booking_fields" => [
                    [
                        "unit_id" => $id,
                        "responses" => [
                            [
                                "booking_fields_id" => "first_name",
                                "responses" => [
                                    $traveler['firstname']
                                ]
                            ],
                            [
                                "booking_fields_id" => "last_name",
                                "responses" => [
                                    $traveler['lastname']
                                ]
                            ]
                        ]
                    ],
                ]
            ];
        }

        echo "data : " . json_encode($data) . '<br>';

        $response = $this->postToLinktivity("start-booking", $data, $timestamp, $signature);
        if (!$response) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form1", "Failed to communicate with Linktivity API.");
        }

        $this->handleLinktivityResponse($response, $traveler, $product, $order);
    }

    private function linktivity_form2($order, $traveler, $product, $products_plans)
    {
        $response = $this->timestamplinktivitytest("v1/start-booking");
        $data = json_decode($response, true);

        if (!$data || !isset($data['signature'], $data['timestamp'])) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form2", "Invalid response from Linktivity API.");
        }

        $signature = $data['signature'];
        $timestamp = $data['timestamp'];

        $linktivity_price_information_items_stmt = $this->conn->query("SELECT * FROM `linktivity_price_information_items` WHERE linktivity_plans_id = " . $products_plans['linktivity_plans_id']);
        $linktivity_price_information_items = $linktivity_price_information_items_stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($linktivity_price_information_items)) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form2", "No pricing information found for plan ID: {$products_plans['linktivity_plans_id']}");
        }

        $plan_start_time_id = $linktivity_price_information_items[0]['start_times_id'];
        $linktivity_plans = $this->conn->query("SELECT * FROM `linktivity_plans` WHERE linktivity_plans_id  = " . $products_plans['linktivity_plans_id']);
        $linktivity_plans = $linktivity_plans->fetchAll(PDO::FETCH_ASSOC);

        $id = null;

        foreach ($linktivity_price_information_items as $item) {
            if (stripos($item['name'], $products_plans['name']) !== false) {
                $id = $item['id'];
            }

            if (stripos($item['name'], $products_plans['name']) !== false) {
                $id = $item['id'];
            }
        }

        if (!$id) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form2", "No matching unit ID found.");
        }

        if (strpos($traveler['type'], "ผู้ใหญ่") !== false) {
            $adults[] = [
                [
                    "booking_fields_id" => "first_name",
                    "responses" => [
                        $traveler['firstname']
                    ]
                ],
                [
                    "booking_fields_id" => "last_name",
                    "responses" => [
                        $traveler['lastname']
                    ]
                ]
            ];

            $adultform[] = [
                "unit_id" => $id,
                "name" => "adult",
                "passport_first_name" => $traveler['firstname'],
                "passport_last_name" => $traveler['lastname'],
                "date_of_birth" => $traveler['birthday'],
                "gender" => ($traveler['gender'] === 'ผู้ชาย') ? "MALE" : "FEMALE",
                "passport_number" => $traveler['passport'],
                "passport_nationality" => "THA"
            ];

            $data = [
                "language_code" => "EN",
                "activity_id" => $product['id_api'],
                "plan_id" => $linktivity_plans[0]['id'],
                "plan_start_time_id" => $plan_start_time_id,
                "agent_booking_id" => "JAPAN ALL PASS",
                "plan_unit_items" => [
                    [
                        "id" => $id,
                        "count" => 1
                    ],
                ],
                "display_currency_code" => "JPY",
                "participant_first_name" => "JAPAN",
                "participant_last_name" => "ALL PASS",
                "participant_email_address" => "japanallpass.ticket@gmail.com",
                "destination_tel" => "0828289988",
                "per_participants_booking_fields" => [
                    [
                        "unit_id" => $id,
                        "responses" => array_merge(...$adults)
                    ],
                ],
                "extended_participant_fields" => $adultform
            ];
        }

        if (strpos($traveler['type'], "เด็ก") !== false) {
            $children[] = [
                [
                    "booking_fields_id" => "first_name",
                    "responses" => [
                        $traveler['firstname']
                    ]
                ],
                [
                    "booking_fields_id" => "last_name",
                    "responses" => [
                        $traveler['lastname']
                    ]
                ]
            ];

            $childform[] = [
                "unit_id" => $id,
                "name" => "child",
                "passport_first_name" => $traveler['firstname'],
                "passport_last_name" => $traveler['lastname'],
                "date_of_birth" => $traveler['birthday'],
                "gender" => ($traveler['gender'] === 'ผู้ชาย') ? "MALE" : "FEMALE",
                "passport_number" => $traveler['passport'],
                "passport_nationality" => "THA"
            ];

            $data = [
                "language_code" => "EN",
                "activity_id" => $product['id_api'],
                "plan_id" => $linktivity_plans[0]['id'],
                "plan_start_time_id" => $plan_start_time_id,
                "agent_booking_id" => "JAPAN ALL PASS",
                "plan_unit_items" => [
                    [
                        "id" => $id,
                        "count" => 1 // Assuming 1 for this example, adjust as necessary
                    ]
                ],
                "display_currency_code" => "JPY",
                "participant_first_name" => "JAPAN",
                "participant_last_name" => "ALL PASS",
                "participant_email_address" => "japanallpass.ticket@gmail.com",
                "destination_tel" => "0828289988",
                "per_participants_booking_fields" => [
                    [
                        "unit_id" => $id,
                        "responses" => array_merge(...$children)
                    ]
                ],
                "extended_participant_fields" => $childform
            ];
        }

        echo "data : " . json_encode($data) . '<br>';

        $response = $this->postToLinktivity("start-booking", $data, $timestamp, $signature);

        if (!$response) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form2", "Failed to communicate with Linktivity API.");
        }

        $this->handleLinktivityResponse($response, $traveler, $product, $order);
    }

    private function linktivity_form3($order, $traveler, $product, $products_plans)
    {
        $response = $this->timestamplinktivitytest("v1/start-booking");
        $data = json_decode($response, true);
        $signature = $data['signature'];
        $timestamp = $data['timestamp'];

        $linktivity_price_information_items_stmt = $this->conn->query("SELECT * FROM `linktivity_price_information_items` WHERE linktivity_plans_id = " . $products_plans['linktivity_plans_id']);
        $linktivity_price_information_items = $linktivity_price_information_items_stmt->fetchAll(PDO::FETCH_ASSOC);
        $plan_start_time_id = $linktivity_price_information_items[0]['start_times_id'];

        $linktivity_plans = $this->conn->query("SELECT * FROM `linktivity_plans` WHERE linktivity_plans_id  = " . $products_plans['linktivity_plans_id']);
        $linktivity_plans = $linktivity_plans->fetchAll(PDO::FETCH_ASSOC);

        $id = null;

        foreach ($linktivity_price_information_items as $item) {
            if (stripos($item['name'], $products_plans['name']) !== false) {
                $id = $item['id'];
            }

            if (stripos($item['name'], $products_plans['name']) !== false) {
                $id = $item['id'];
            }
        }

        $data = [
            "language_code" => "EN",
            "activity_id" => $product['id_api'],
            "plan_id" => $linktivity_plans[0]['id'],
            "plan_start_time_id" => $plan_start_time_id,
            "agent_booking_id" => "JAPAN ALL PASS",
            "plan_unit_items" => [
                [
                    "id" => $id,
                    "count" => 1
                ],
            ],
            "display_currency_code" => "JPY",
            "participant_first_name" => "JAPAN",
            "participant_last_name" => "ALL PASS",
            "participant_email_address" => "japanallpass.ticket@gmail.com",
            "destination_tel" => "0828289988",
        ];


        echo "data : " . json_encode($data) . '<br>';

        $response = $this->postToLinktivity("start-booking", $data, $timestamp, $signature);
        $this->handleLinktivityResponse($response, $traveler, $product, $order);
    }

    private function linktivity_form4($order, $traveler, $product, $products_plans)
    {
        $response = $this->timestamplinktivitytest("v1/start-booking");
        $data = json_decode($response, true);

        if (!$data || !isset($data['signature'], $data['timestamp'])) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form3", "Invalid response from Linktivity API.");
        }

        $signature = $data['signature'];
        $timestamp = $data['timestamp'];

        $linktivity_price_information_items_stmt = $this->conn->query("SELECT * FROM `linktivity_price_information_items` WHERE linktivity_plans_id = " . $products_plans['linktivity_plans_id']);
        $linktivity_price_information_items = $linktivity_price_information_items_stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($linktivity_price_information_items)) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form3", "No pricing information found for plan ID: {$products_plans['linktivity_plans_id']}");
        }

        $plan_start_time_id = $linktivity_price_information_items[0]['start_times_id'];

        $linktivity_plans = $this->conn->query("SELECT * FROM `linktivity_plans` WHERE linktivity_plans_id  = " . $products_plans['linktivity_plans_id']);
        $linktivity_plans = $linktivity_plans->fetchAll(PDO::FETCH_ASSOC);
        // เตรียมคำสั่ง SQL โดยใช้ ? แทนตัวแปร
        $stmt = $this->conn->prepare("SELECT id FROM `linktivity_price_information_items` WHERE linktivity_plans_id = :linktivity_plans_id AND name = :name");

        // ผูกค่าตัวแปรเข้ากับ prepared statement
        $stmt->bindParam(':linktivity_plans_id', $products_plans['linktivity_plans_id'], PDO::PARAM_INT);
        $stmt->bindParam(':name', $traveler['type_en'], PDO::PARAM_STR);

        // รันคำสั่ง SQL
        $stmt->execute();

        // ดึงผลลัพธ์
        $linktivity_unit_id = $stmt->fetchAll(PDO::FETCH_ASSOC);


        $postData = json_encode([
            "products_plans_id" => [$products_plans['products_plans_id']], // Ensure it's an array of IDs
            "date" => $traveler['day_use'] // Ensure this is the correct format for the date
        ]);
        // echo 'postData:' . print_r($postData)  . '<br>' ;
        echo 'order:' . $order['order_id'] . '<br>';
        echo 'travler_type_En:' . print_r($linktivity_unit_id) . '<br>';

        // cURL setup
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://api.japanallpass.com/api/products/linktivity_calendar');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($postData)
        ]);

        // Execute the request
        $response = curl_exec($ch);

        // Error handling
        if (curl_errno($ch)) {
            echo 'Error:' . curl_error($ch);
        } else {
            $responseData = json_decode($response, true);

            $result = null;

            foreach ($responseData['data'] as $item) {
                foreach ($item['start_times'] as $startTime) {
                    $travelerTimeFormatted = substr($traveler['time_use'], 0, 5); // Get the first 5 characters (HH:MM)
                    if ($startTime['time'] === $travelerTimeFormatted) {
                        $plan_start_time_id = $startTime['id'];
                        break 2; // Break out of both loops
                    }
                }
            }
            echo 'Response: ' . $response . '<br>';
            echo 'ResponseData : ' . print_r($responseData) . '<br>';


        }

        curl_close($ch);


        $id = $linktivity_unit_id[0]['id'] ?? null;

        if (!$id) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form3", "No matching unit ID found.");
        }

        $data = [
            "language_code" => "EN",
            "activity_id" => $product['id_api'],
            "plan_id" => $linktivity_plans[0]['id'],
            "target_date" => $traveler['day_use'],
            "plan_start_time_id" => $plan_start_time_id,
            "plan_unit_items" => [
                [
                    "id" => $id,
                    "count" => 1
                ]
            ],
            "display_currency_code" => "JPY",
            "participant_first_name" => "JAPAN",
            "participant_last_name" => "ALL PASS",
            "participant_email_address" => "japanallpass.ticket@gmail.com",
            "destination_tel" => "0828289988",
            "per_participants_booking_fields" => [
                [
                    "unit_id" => $id,
                    "responses" => [
                        [
                            "booking_fields_id" => "first_name",
                            "responses" => [
                                $traveler['firstname']
                            ]
                        ],
                        [
                            "booking_fields_id" => "last_name",
                            "responses" => [
                                $traveler['lastname']
                            ]
                        ]
                    ]
                ]
            ],
            "destination_email" => $order['email']
        ];

        echo "data : " . json_encode($data) . '<br>';
        $response = $this->postToLinktivity("start-booking", $data, $timestamp, $signature);

        if (!$response) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form3", "Failed to communicate with Linktivity API.");
            return;
        }

        $this->handleLinktivityResponse($response, $traveler, $product, $order);
    }

    private function linktivity_form5($order, $traveler, $product, $products_plans)
    {
        $response = $this->timestamplinktivitytest("v1/start-booking");
        $data = json_decode($response, true);

        if (!$data || !isset($data['signature'], $data['timestamp'])) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form5", "Invalid response from Linktivity API.");
        }

        $signature = $data['signature'];
        $timestamp = $data['timestamp'];

        $linktivity_price_information_items_stmt = $this->conn->query("SELECT * FROM `linktivity_price_information_items` WHERE linktivity_plans_id = " . $products_plans['linktivity_plans_id']);
        $linktivity_price_information_items = $linktivity_price_information_items_stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($linktivity_price_information_items)) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form5", "No pricing information found for plan ID: {$products_plans['linktivity_plans_id']}");
        }

        $plan_start_time_id = $linktivity_price_information_items[0]['start_times_id'];

        $linktivity_plans = $this->conn->query("SELECT * FROM `linktivity_plans` WHERE linktivity_plans_id  = " . $products_plans['linktivity_plans_id']);
        $linktivity_plans = $linktivity_plans->fetchAll(PDO::FETCH_ASSOC);

        $id = null;

        foreach ($linktivity_price_information_items as $item) {
            if (stripos($item['name'], $products_plans['name']) !== false) {
                $id = $item['id'];
            }

            if (stripos($item['name'], $products_plans['name']) !== false) {
                $id = $item['id'];
            }
        }

        if (!$id) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form5", "No matching unit ID found.");
        }

        $data = [
            "language_code" => "EN",
            "activity_id" => $product['id_api'],
            "plan_id" => $linktivity_plans[0]['id'],
            "target_date" => $traveler['day_use'],
            "plan_start_time_id" => $plan_start_time_id,
            "plan_unit_items" => [
                [
                    "id" => $id,
                    "count" => 1
                ]
            ],
            "display_currency_code" => "JPY",
            "participant_first_name" => "JAPAN",
            "participant_last_name" => "ALL PASS",
            "participant_email_address" => "japanallpass.ticket@gmail.com",
            "destination_tel" => "0828289988",
            "per_participants_booking_fields" => [
                [
                    "unit_id" => $id,
                    "responses" => [
                        [
                            "booking_fields_id" => "first_name",
                            "responses" => [
                                $traveler['firstname']
                            ]
                        ],
                        [
                            "booking_fields_id" => "last_name",
                            "responses" => [
                                $traveler['lastname']
                            ]
                        ]
                    ]
                ]
            ]
        ];

        // echo "data : " . json_encode($data) . '<br>';

        $response = $this->postToLinktivity("start-booking", $data, $timestamp, $signature);

        if (!$response) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form5", "Failed to communicate with Linktivity API.");
        }

        $this->handleLinktivityResponse($response, $traveler, $product, $order);
    }

    public function linktivity_form_pack($order, $traveler, $product, $products_plans)
    {
        try {
            $response = $this->timestamplinktivitytest("v1/start-booking");
            $data = json_decode($response, true);

            if (!$data || !isset($data['signature'], $data['timestamp'])) {
                $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form_pack", "Invalid response from Linktivity API.");
            }

            $signature = $data['signature'];
            $timestamp = $data['timestamp'];
            $order_product_id = $traveler['order_product_id'];

            // Fetch order product data
            $order_product = $this->conn->query("SELECT * FROM `order_product` WHERE order_product_id = $order_product_id");
            $order_product_data = $order_product->fetchAll(PDO::FETCH_ASSOC);

            if (!$order_product_data) {
                $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form_pack", "No order product found for ID: $order_product_id");
                throw new Exception("No order product found for ID: $order_product_id");
            }

            $sql1 = $this->conn->query("SELECT * FROM `order_traveler` WHERE order_product_id = $order_product_id AND type LIKE '%เด็ก%'");
            $row1 = $sql1->fetchAll(PDO::FETCH_ASSOC);

            if ($row1) {
                // Check if status_download is 0 in the order_product_data
                if ($order_product_data[0]['status_download'] == 0) {

                    $linktivity_price_information_items_stmt = $this->conn->query("SELECT * FROM `linktivity_price_information_items` WHERE linktivity_plans_id = " . $products_plans['linktivity_plans_id']);
                    $linktivity_price_information_items = $linktivity_price_information_items_stmt->fetchAll(PDO::FETCH_ASSOC);
                    $plan_start_time_id = $linktivity_price_information_items[0]['start_times_id'];

                    $linktivity_plans = $this->conn->query("SELECT * FROM `linktivity_plans` WHERE linktivity_plans_id  = " . $products_plans['linktivity_plans_id']);
                    $linktivity_plans = $linktivity_plans->fetchAll(PDO::FETCH_ASSOC);

                    if (!$linktivity_plans) {
                        $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form_pack", "No plans found for plan ID: {$products_plans['linktivity_plans_id']}");
                    }

                    $order_traveler = $this->conn->query("SELECT * FROM `order_traveler` WHERE order_product_id = $order_product_id AND order_id = {$order['order_id']}");
                    $order_traveler_data = $order_traveler->fetchAll(PDO::FETCH_ASSOC);

                    $required_fields_upon_booking = $linktivity_price_information_items[0]['required_fields_upon_booking'];


                    $id_adult = $id_child = null;

                    foreach ($linktivity_price_information_items as $item) {
                        if (strpos($item['type'], "ผู้ใหญ่") !== false) {
                            $id_adult = $item['id'];
                        }
                        if (strpos($item['type'], "เด็ก") !== false) {
                            $id_child = $item['id'];
                        }
                        if ($id_adult && $id_child)
                            break; // Exit loop if both are found
                    }

                    if ($required_fields_upon_booking == 1) {
                        $id = null;
                        foreach ($order_traveler_data as $item) {
                            if (strpos($item['type'], "ผู้ใหญ่") !== false) {
                                $id = $id_adult;
                            }
                            if (strpos($item['type'], "เด็ก") !== false) {
                                $id = $id_child;
                            }

                            $extended_participant_fields[] = array(
                                "unit_id" => $id,
                                "passport_first_name" => $item['firstname'],
                                "passport_last_name" => $item['lastname']
                            );
                        }

                        $data = [
                            "language_code" => "EN",
                            "activity_id" => $product['id_api'],
                            "plan_id" => $linktivity_plans[0]['id'],
                            "plan_start_time_id" => $plan_start_time_id,
                            "agent_booking_id" => "JAPAN ALL PASS",
                            "plan_unit_items" => [
                                [
                                    "id" => $id_adult,
                                    "count" => (int) $order_product_data[0]['adult_count']
                                ],
                                [
                                    "id" => $id_child,
                                    "count" => (int) $order_product_data[0]['child_count']
                                ],
                            ],
                            "display_currency_code" => "JPY",
                            "participant_first_name" => "JAPAN",
                            "participant_last_name" => "ALL PASS",
                            "participant_email_address" => "japanallpass.ticket@gmail.com",
                            "destination_tel" => "0828289988",
                            "extended_participant_fields" => $extended_participant_fields
                        ];
                    } else {
                        $id = null;
                        foreach ($order_traveler_data as $item) {
                            if (strpos($item['type'], "ผู้ใหญ่") !== false) {
                                $id = $id_adult;
                            }
                            if (strpos($item['type'], "เด็ก") !== false) {
                                $id = $id_child;
                            }


                            $extended_participant_fields[] = array(
                                "unit_id" => $id,
                                "responses" => [
                                    [
                                        "booking_fields_id" => "first_name",
                                        "responses" => $item['firstname'] // Fixed first_name value
                                    ],
                                    [
                                        "booking_fields_id" => "last_name",
                                        "responses" => $item['lastname'] // Fixed last_name value
                                    ]
                                ]
                            );
                        }


                        $data = [
                            "language_code" => "EN",
                            "activity_id" => $product['id_api'],
                            "plan_id" => $linktivity_plans[0]['id'],
                            "plan_start_time_id" => $plan_start_time_id,
                            "agent_booking_id" => "JAPAN ALL PASS",
                            "plan_unit_items" => [
                                [
                                    "id" => $id_adult,
                                    "count" => (int) $order_product_data[0]['adult_count']
                                ],
                                [
                                    "id" => $id_child,
                                    "count" => (int) $order_product_data[0]['child_count']
                                ],
                            ],
                            "display_currency_code" => "JPY",
                            "participant_first_name" => "JAPAN",
                            "participant_last_name" => "ALL PASS",
                            "participant_email_address" => "japanallpass.ticket@gmail.com",
                            "destination_tel" => "0828289988",
                            "extended_participant_fields" => $extended_participant_fields

                        ];
                    }

                    echo "data : " . json_encode($data) . '<br>';

                    $response = $this->postToLinktivity("start-booking", $data, $timestamp, $signature);
                    $this->handleLinktivityResponse($response, $traveler, $product, $order);

                    if (!$response) {
                        $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form_pack", "Failed to communicate with Linktivity API.");
                    }

                    $stmt = $this->conn->prepare("UPDATE `order_product` SET status_download = :status WHERE order_product_id = :order_product_id");
                    $stmt->execute([
                        'status' => 1,
                        'order_product_id' => $order_product_id,
                    ]);
                }
            } else {
                $this->linktivity_form1($order, $product, $traveler, $products_plans);
            }

        } catch (Exception $e) {
            error_log("❌ Application Error: " . $e->getMessage());
            echo json_encode(["error" => "An error occurred: " . $e->getMessage()]);
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ linktivity_form_pack", $e->getMessage());
        }
    }

    private function postToLinktivity($endpoint, $data, $timestamp, $signature)
    {
        $url = "https://api.linktivity.io/v1/{$endpoint}";

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'grpc-metadata-timestamp: ' . $timestamp,
            'grpc-metadata-ota-id: JAP',
            'grpc-metadata-group-id: 411',
            'grpc-metadata-api-key-id: gUN8oWQXiQ1A10qZ',
            'grpc-metadata-signature-key: ' . $signature,
            'Content-Type: application/json',
        ]);

        $result = curl_exec($ch);
        curl_close($ch);

        return json_decode($result, true);
    }

    private function handleLinktivityResponse($response, $traveler, $product, $order)
    {
        if ($response && isset($response['session_id'])) {
            $session_id = $response['session_id'];
            $update = $this->conn->prepare("UPDATE `order_traveler` SET session_id = :session_id WHERE order_traveler_id = :order_traveler_id");
            $update->execute([
                'session_id' => $session_id,
                'order_traveler_id' => $traveler['order_traveler_id']
            ]);

            $dataFinalize = ["session_id" => $session_id];
            $response = $this->timestamplinktivitytest("v1/finalize-booking");
            $data = json_decode($response, true);
            $signature = $data['signature'];
            $timestamp = $data['timestamp'];

            $finalizeResponse = $this->postToLinktivity("finalize-booking", $dataFinalize, $timestamp, $signature);

            if ($finalizeResponse && isset($finalizeResponse['booking_id'])) {
                $booking_id = $finalizeResponse['booking_id'];
                $update = $this->conn->prepare("UPDATE `order_traveler` SET booking_id = :booking_id WHERE order_traveler_id = :order_traveler_id");
                $update->execute([
                    'booking_id' => $booking_id,
                    'order_traveler_id' => $traveler['order_traveler_id']
                ]);

                $response = $this->timestamplinktivitytest("v1/get-booking-details");
                $data = json_decode($response, true);
                $signature = $data['signature'];
                $timestamp = $data['timestamp'];

                $dataDetails = ["booking_id" => $booking_id, "include_child_booking_summaries" => true];
                $detailsResponse = $this->postToLinktivity("get-booking-details", $dataDetails, $timestamp, $signature);

                if ($detailsResponse && isset($detailsResponse['voucher']['printable_url'])) {
                    $voucher = $detailsResponse['voucher']['printable_url'];
                    $update = $this->conn->prepare("UPDATE `order_traveler` SET voucher = :voucher WHERE order_traveler_id = :order_traveler_id");
                    $update->execute([
                        'voucher' => $voucher,
                        'order_traveler_id' => $traveler['order_traveler_id']
                    ]);

                    $order = $this->conn->query("SELECT * FROM `order` WHERE order_id = " . $traveler['order_id']);
                    $order = $order->fetchAll(PDO::FETCH_ASSOC);

                    $no_jp = substr($order[0]['number_order'], 2);
                    $numId = $this->mod_dri((int) $no_jp);


                    $this->downloadlinktivityTicket($voucher, $numId, $traveler['order_traveler_id'], $traveler, $product, $order);
                } else {
                    echo "Failed to get booking details.";
                }
            } else {
                echo "Failed to finalize booking.";
            }
        } else {
            echo "Failed to start booking.";
        }
    }

    public function downloadlinktivityTicket($voucherUrl, $number_order, $order_traveler_id, $traveler, $product, $order)
    {
        // $downloadPath = __DIR__ . '/../fileall/' . $number_order . '/e_ticket';
        $downloadPath = '/home/vhost/nooxs/api/fileall/' . $number_order . '/' . "e_ticket_" . $traveler['order_traveler_id'];

        if (!is_dir($downloadPath)) {
            mkdir($downloadPath, 0777, true);
        }
        if ($traveler['firstname'] == null) {
            $fileName = $order[0]['firstname'] . "_" . $order[0]['lastname'] . "_" . $product['code_products'] . ".pdf";
        } else {
            $fileName = $traveler['firstname'] . "_" . $traveler['lastname'] . "_" . $product['code_products'] . ".pdf";
        }
        $filePath = $downloadPath . '/' . $fileName;

        $ch = curl_init($voucherUrl);
        $fp = fopen($filePath, 'wb');

        curl_setopt($ch, CURLOPT_FILE, $fp);
        curl_setopt($ch, CURLOPT_HEADER, 0);

        $success = curl_exec($ch);
        curl_close($ch);
        fclose($fp);

        if ($success) {
            $this->updatestatus_downloadOrderTraveler($order_traveler_id, $filePath);
            echo "Downloaded linktivity Ticket to: " . $filePath . "<br>";
        } else {
            echo "Failed to download voucher.";
        }
    }

    public function mod_dri($num_id)
    {
        $structure = ""; // suppress errors
        $sub1 = $num_id % 16;
        $sub1_hex = sprintf("%02s", dechex($sub1));
        $sub2 = $num_id % 4096;
        $sub2_hex = sprintf("%03s", dechex($sub2));
        $sub3_hex = sprintf("%06s", dechex($num_id));
        // Print Show
        //$ structure ="NUMBER is $num_id TO #<B>".strtoupper($sub1_hex)."/".strtoupper($sub2_hex)."/".strtoupper($sub3_hex)."</B><br>";
        $structure = strtoupper($sub1_hex) . "/" . strtoupper($sub2_hex) . "/" . strtoupper($sub3_hex);
        $structure = strtoupper($structure);
        return $structure;
    }




    public function jtrform($order, $product, $traveler, $products_plans)
    {
        $id_api = $product['id_api'];

        $firstname = $traveler['firstname'];
        $lastname = $traveler['lastname'];
        $travel_date = $traveler['day_use'];

        date_default_timezone_set('Asia/Bangkok');
        $currentDateTime = date('Y-m-d H:i:s');

        if ($traveler['jtr_order'] == null) {
            $url = 'http://overseas.jtrchina.com/api/order.jsp';
            $params = [
                'custId' => 6697211,
                'apikey' => '180378FDA253AFD140D2C8B92AA7BE59',
                'param' => '<?xml version="1.0" encoding="utf-8"?>
                <order>
                    <travel_date>' . $travel_date . '</travel_date>
                    <info_id>' . $id_api . '</info_id>
                    <user_id></user_id>
                    <cust_id>6697211</cust_id>
                    <get_type></get_type>
                    <order_source_id></order_source_id>
                    <order_memo></order_memo>
                    <seat></seat>
                    <num>1</num>
                        <link_man>' . $firstname . ' ' . $lastname . '</link_man>
                        <link_phone></link_phone>
                        <link_email>info@japanallpass.com</link_email>
                    <peoples>
                        <people>
                            <link_man>' . $firstname . ' ' . $lastname . '</link_man>
                            <link_email>' . $order['email'] . '</link_email>
                        </people>
                    </peoples>
                    <conds/>
                </order>'
            ];


            $queryParams = http_build_query($params);

            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $url . '?' . $queryParams);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Cookie: JSESSIONID=DB6A5E6CA958F2DA62F61FB676350FE0'
            ]);

            $response = curl_exec($ch);

            if ($response === false || empty($response)) {
                $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ jtrform", "Failed to fetch response from JTR API.");
                return;
            }

            if (curl_errno($ch)) {
                echo 'Error:' . curl_error($ch);
            } else {
                $xml = simplexml_load_string($response);
                if ($xml !== false) {
                    $order_no = (string) $xml->order_id;
                    echo $order_no;


                    $xml = simplexml_load_string($response);
                    if ($xml !== false) {
                        $order_no = (string) $xml->order_id;
                        echo $order_no;

                        // Update the order number in the database
                        $stmt = $this->conn->prepare("UPDATE `order_traveler` SET jtr_order = :jtr_order , updated_at = :updated_at WHERE order_traveler_id = :order_traveler_id");
                        $stmt->execute([
                            'jtr_order' => $order_no,
                            'updated_at' => $currentDateTime,
                            'order_traveler_id' => $traveler['order_traveler_id'],
                        ]);

                        if ($traveler['jtr_status'] == 0) {
                            // Make the payment request using cURL
                            $payment_url = 'http://overseas.jtrchina.com/api/pay.jsp?custId=6697211&apikey=180378FDA253AFD140D2C8B92AA7BE59&orderId=' . $order_no;
                            $payment_ch = curl_init();

                            curl_setopt($payment_ch, CURLOPT_URL, $payment_url);
                            curl_setopt($payment_ch, CURLOPT_RETURNTRANSFER, 1);
                            curl_setopt($payment_ch, CURLOPT_CUSTOMREQUEST, 'GET');
                            curl_setopt($payment_ch, CURLOPT_HTTPHEADER, [
                                'Cookie: JSESSIONID=1F2B39FFBEE208ACC81FFB1482E9DEE7'
                            ]);

                            $payment_response = curl_exec($payment_ch);

                            if (curl_errno($payment_ch)) {
                                echo 'Payment Error:' . curl_error($payment_ch);
                            } else {
                                $payment_xml = simplexml_load_string($payment_response);
                                if ($payment_xml !== false) {
                                    $status = (string) $payment_xml->status;
                                    echo 'Status: ' . $status;
                                    $stmt = $this->conn->prepare("UPDATE `order_traveler` SET jtr_status = :jtr_status , updated_at = :updated_at WHERE order_traveler_id = :order_traveler_id");
                                    $stmt->execute([
                                        'jtr_order' => $status,
                                        'updated_at' => $currentDateTime,
                                        'order_traveler_id' => $traveler['order_traveler_id'],
                                    ]);

                                    $url = 'http://overseas.jtrchina.com/api/orderDetail.jsp?custId=6697211&apikey=180378FDA253AFD140D2C8B92AA7BE59&orderId=' . $traveler['jtr_order'];

                                    $ch = curl_init();

                                    curl_setopt($ch, CURLOPT_URL, $url);
                                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                                    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
                                    curl_setopt($ch, CURLOPT_HTTPHEADER, []);

                                    $response = curl_exec($ch);

                                    if (curl_errno($ch)) {
                                        echo 'Error:' . curl_error($ch);
                                    } else {
                                        $xml = simplexml_load_string($response);
                                        if ($xml !== false) {
                                            $codeUrl = (string) $xml->orders->order->codeUrls->codeUrl->codeUrl;

                                            foreach ($xml->orders->order->codeUrls->codeUrl as $codeUrl) {
                                                // ดึงค่าของ <codeUrl> และเพิ่มลงในอาร์เรย์
                                                $codeUrls[] = (string) $codeUrl->codeUrl;
                                            }

                                            if (count($codeUrls) > 1) {
                                                $path = $codeUrls[0];
                                                $path2 = $codeUrls[1];

                                                $stmt = $this->conn->prepare("UPDATE `order_traveler` SET jtr_url_file = :jtr_url_file , jtr_url_file2 = :jtr_url_file2, updated_at = :updated_at WHERE order_traveler_id = :order_traveler_id");
                                                $stmt->execute([
                                                    'jtr_url_file' => $path,
                                                    'jtr_url_file2' => $path2,
                                                    'updated_at' => $currentDateTime,
                                                    'order_traveler_id' => $traveler['order_traveler_id'],
                                                ]);

                                                $no_jp = substr($order['number_order'], 2);
                                                $numId = $this->mod_dri((int) $no_jp);

                                                $status1 = $this->downloadJTRTicket($path, $order['number_order'], $traveler['order_traveler_id'], $product, $traveler);
                                                $status2 = $this->downloadJTRTicket2($path2, $order['number_order'], $traveler['order_traveler_id'], $product, $traveler);

                                                if ($status1 == true && $status2 == true) {
                                                    $stmt = $this->conn->prepare("UPDATE `order_traveler` SET status_download = 1, updated_at = :updated_at WHERE order_traveler_id = :order_traveler_id");
                                                    $stmt->execute([
                                                        'updated_at' => $currentDateTime,
                                                        'order_traveler_id' => $traveler['order_traveler_id'],
                                                    ]);

                                                    echo 'Download Success';
                                                }
                                            } else {
                                                $path = $codeUrls[0];
                                                $stmt = $this->conn->prepare("UPDATE `order_traveler` SET jtr_url_file = :jtr_url_file, updated_at = :updated_at WHERE order_traveler_id = :order_traveler_id");
                                                $stmt->execute([
                                                    'jtr_url_file' => $path,
                                                    'updated_at' => $currentDateTime,
                                                    'order_traveler_id' => $traveler['order_traveler_id'],
                                                ]);

                                                $no_jp = substr($order['number_order'], 2);
                                                $numId = $this->mod_dri((int) $no_jp);

                                                $status1 = $this->downloadJTRTicket($path, $numId, $traveler['order_traveler_id'], $product, $traveler);
                                                if ($status1 == true) {
                                                    $stmt = $this->conn->prepare("UPDATE `order_traveler` SET status_download = 1, updated_at = :updated_at WHERE order_traveler_id = :order_traveler_id");
                                                    $stmt->execute([
                                                        'updated_at' => $currentDateTime,
                                                        'order_traveler_id' => $traveler['order_traveler_id'],
                                                    ]);

                                                    echo 'Download Success';
                                                }

                                            }

                                        } else {
                                            echo 'Failed to parse XML';
                                            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ jtrform", "Failed to parse XML else no 1.");

                                        }
                                    }

                                    curl_close($ch);
                                } else {
                                    echo 'Failed to parse payment XML';
                                    $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ jtrform", "Failed to parse XML else no 2.");
                                }
                            }

                            curl_close($payment_ch);
                        }
                    } else {
                        echo 'Failed to parse XML';
                        $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ jtrform", "Failed to parse XML else no 3.");
                    }
                } else {
                    echo 'Failed to parse XML';
                    $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ jtrform", "Failed to parse XML else no 4.");
                }
            }

            curl_close($ch);
        } else {
            if ($traveler['jtr_status'] == 0) {
                $payment_url = 'http://overseas.jtrchina.com/api/pay.jsp?custId=6697211&apikey=180378FDA253AFD140D2C8B92AA7BE59&orderId=' . $traveler['jtr_order'];
                $payment_ch = curl_init();

                curl_setopt($payment_ch, CURLOPT_URL, $payment_url);
                curl_setopt($payment_ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($payment_ch, CURLOPT_CUSTOMREQUEST, 'GET');
                curl_setopt($payment_ch, CURLOPT_HTTPHEADER, [
                    'Cookie: JSESSIONID=1F2B39FFBEE208ACC81FFB1482E9DEE7'
                ]);

                $payment_response = curl_exec($payment_ch);

                if (curl_errno($payment_ch)) {
                    echo 'Payment Error:' . curl_error($payment_ch);
                } else {
                    $payment_xml = simplexml_load_string($payment_response);
                    if ($payment_xml !== false) {
                        $status = (string) $payment_xml->status;
                        $status = intval($status);
                        echo 'Status: ' . $status;

                        $stmt = $this->conn->prepare("UPDATE `order_traveler` SET jtr_status = :jtr_status , updated_at = :updated_at  WHERE order_traveler_id = :order_traveler_id");
                        $stmt->execute([
                            'jtr_status' => $status,  // Corrected parameter name
                            'updated_at' => $currentDateTime,
                            'order_traveler_id' => $traveler['order_traveler_id'],
                        ]);

                        $url = 'http://overseas.jtrchina.com/api/orderDetail.jsp?custId=6697211&apikey=180378FDA253AFD140D2C8B92AA7BE59&orderId=' . $traveler['jtr_order'];

                        $ch = curl_init();

                        curl_setopt($ch, CURLOPT_URL, $url);
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
                        curl_setopt($ch, CURLOPT_HTTPHEADER, []);


                        $response = curl_exec($ch);

                        if (curl_errno($ch)) {
                            echo 'Error:' . curl_error($ch);
                        } else {
                            $xml = simplexml_load_string($response);

                            if ($xml !== false) {
                                $codeUrl = (string) $xml->orders->order->codeUrls->codeUrl->codeUrl;

                                foreach ($xml->orders->order->codeUrls->codeUrl as $codeUrl) {
                                    // ดึงค่าของ <codeUrl> และเพิ่มลงในอาร์เรย์
                                    $codeUrls[] = (string) $codeUrl->codeUrl;
                                }

                                if (count($codeUrls) > 1) {
                                    $path = $codeUrls[0];
                                    $path2 = $codeUrls[1];

                                    $stmt = $this->conn->prepare("UPDATE `order_traveler` SET jtr_url_file = :jtr_url_file , jtr_url_file2 = :jtr_url_file2, updated_at = :updated_at WHERE order_traveler_id = :order_traveler_id");
                                    $stmt->execute([
                                        'jtr_url_file' => $path,
                                        'jtr_url_file2' => $path2,
                                        'updated_at' => $currentDateTime,
                                        'order_traveler_id' => $traveler['order_traveler_id'],
                                    ]);

                                    $no_jp = substr($order['number_order'], 2);
                                    $numId = $this->mod_dri((int) $no_jp);

                                    $status1 = $this->downloadJTRTicket($path, $order['number_order'], $traveler['order_traveler_id'], $product, $traveler);
                                    $status2 = $this->downloadJTRTicket2($path2, $order['number_order'], $traveler['order_traveler_id'], $product, $traveler);

                                    if ($status1 == true && $status2 == true) {
                                        $stmt = $this->conn->prepare("UPDATE `order_traveler` SET status_download = 1, updated_at = :updated_at WHERE order_traveler_id = :order_traveler_id");
                                        $stmt->execute([
                                            'updated_at' => $currentDateTime,
                                            'order_traveler_id' => $traveler['order_traveler_id'],
                                        ]);

                                        echo 'Download Success';
                                    }
                                } else {
                                    $path = $codeUrls[0];
                                    $stmt = $this->conn->prepare("UPDATE `order_traveler` SET jtr_url_file = :jtr_url_file, updated_at = :updated_at WHERE order_traveler_id = :order_traveler_id");
                                    $stmt->execute([
                                        'jtr_url_file' => $path,
                                        'updated_at' => $currentDateTime,
                                        'order_traveler_id' => $traveler['order_traveler_id'],
                                    ]);

                                    $no_jp = substr($order['number_order'], 2);
                                    $numId = $this->mod_dri((int) $no_jp);

                                    $status1 = $this->downloadJTRTicket($path, $numId, $traveler['order_traveler_id'], $product, $traveler);
                                    if ($status1 == true) {
                                        $stmt = $this->conn->prepare("UPDATE `order_traveler` SET status_download = 1, updated_at = :updated_at WHERE order_traveler_id = :order_traveler_id");
                                        $stmt->execute([
                                            'updated_at' => $currentDateTime,
                                            'order_traveler_id' => $traveler['order_traveler_id'],
                                        ]);

                                        echo 'Download Success';
                                    }

                                }

                            } else {
                                echo 'Failed to parse XML';
                                $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ jtrform", "Failed to parse XML else no 5.");

                            }
                        }

                        curl_close($ch);
                    } else {
                        echo 'Failed to parse payment XML';
                        $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ jtrform", "Failed to parse XML else no 6.");
                    }
                }

                curl_close($payment_ch);
            } else {
                $url = 'http://overseas.jtrchina.com/api/orderDetail.jsp?custId=6697211&apikey=180378FDA253AFD140D2C8B92AA7BE59&orderId=' . $traveler['jtr_order'];
                echo $url;
                $ch = curl_init();

                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
                curl_setopt($ch, CURLOPT_HTTPHEADER, []);

                $response = curl_exec($ch);

                if (curl_errno($ch)) {
                    echo 'Error:' . curl_error($ch);
                } else {
                    $xml = simplexml_load_string($response);
                    if ($xml !== false) {
                        $codeUrl = (string) $xml->orders->order->codeUrls->codeUrl->codeUrl;

                        foreach ($xml->orders->order->codeUrls->codeUrl as $codeUrl) {
                            // ดึงค่าของ <codeUrl> และเพิ่มลงในอาร์เรย์
                            $codeUrls[] = (string) $codeUrl->codeUrl;
                        }

                        if (count($codeUrls) > 1) {
                            $path = $codeUrls[0];
                            $path2 = $codeUrls[1];

                            $stmt = $this->conn->prepare("UPDATE `order_traveler` SET jtr_url_file = :jtr_url_file , jtr_url_file2 = :jtr_url_file2, updated_at = :updated_at WHERE order_traveler_id = :order_traveler_id");
                            $stmt->execute([
                                'jtr_url_file' => $path,
                                'jtr_url_file2' => $path2,
                                'updated_at' => $currentDateTime,
                                'order_traveler_id' => $traveler['order_traveler_id'],
                            ]);

                            $no_jp = substr($order['number_order'], 2);
                            $numId = $this->mod_dri((int) $no_jp);

                            $status1 = $this->downloadJTRTicket($path, $order['number_order'], $traveler['order_traveler_id'], $product, $traveler);
                            $status2 = $this->downloadJTRTicket2($path2, $order['number_order'], $traveler['order_traveler_id'], $product, $traveler);

                            if ($status1 == true && $status2 == true) {
                                $stmt = $this->conn->prepare("UPDATE `order_traveler` SET status_download = 1, updated_at = :updated_at WHERE order_traveler_id = :order_traveler_id");
                                $stmt->execute([
                                    'updated_at' => $currentDateTime,
                                    'order_traveler_id' => $traveler['order_traveler_id'],
                                ]);

                                echo 'Download Success';
                            }
                        } else {
                            $path = $codeUrls[0];
                            $stmt = $this->conn->prepare("UPDATE `order_traveler` SET jtr_url_file = :jtr_url_file, updated_at = :updated_at WHERE order_traveler_id = :order_traveler_id");
                            $stmt->execute([
                                'jtr_url_file' => $path,
                                'updated_at' => $currentDateTime,
                                'order_traveler_id' => $traveler['order_traveler_id'],
                            ]);

                            $no_jp = substr($order['number_order'], 2);
                            $numId = $this->mod_dri((int) $no_jp);

                            $status1 = $this->downloadJTRTicket($path, $numId, $traveler['order_traveler_id'], $product, $traveler);
                            if ($status1 == true) {
                                $stmt = $this->conn->prepare("UPDATE `order_traveler` SET status_download = 1, updated_at = :updated_at WHERE order_traveler_id = :order_traveler_id");
                                $stmt->execute([
                                    'updated_at' => $currentDateTime,
                                    'order_traveler_id' => $traveler['order_traveler_id'],
                                ]);

                                echo 'Download Success';
                            }

                        }

                    } else {
                        echo 'Failed to parse XML';
                        $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ jtrform", "Failed to parse XML else no 7.");
                    }
                }

                curl_close($ch);
            }
        }
    }

    public function downloadJTRTicket($voucherUrl, $number_order, $order_traveler_id, $product, $traveler)
    {
        // Debugging: Print the voucher URL
        echo $voucherUrl . "<br>";

        // Define the download path
        $downloadPath = '/home/vhost/nooxs/api/fileall/' . $number_order . '/' . "e_ticket_" . $traveler['order_traveler_id'];

        // Create the directory if it does not exist
        if (!is_dir($downloadPath)) {
            if (!mkdir($downloadPath, 0777, true)) {
                echo "Failed to create directories: " . $downloadPath . "<br>";
                $this->sendMessageNotiErrorLog($number_order . "-" . $order_traveler_id, "Directory Error", "Failed to create or access directory: " . $downloadPath);
                return false;
            }
        }

        // Define the file name and path
        $fileName = $traveler['firstname'] . "_" . $traveler['lastname'] . "_" . $product['code_products'] . ".pdf";
        $filePath = $downloadPath . '/' . $fileName;

        // Initialize cURL session
        $ch = curl_init($voucherUrl);
        $fp = fopen($filePath, 'wb');

        if ($fp === false) {
            echo "Failed to open file for writing: " . $filePath . "<br>";
            $this->sendMessageNotiErrorLog($number_order . "-" . $order_traveler_id, "File Error", "Failed to open file for writing: " . $filePath);
            return false;
        }

        // Set cURL options
        curl_setopt($ch, CURLOPT_FILE, $fp);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1); // Follow redirects if any

        // Execute the cURL session
        $success = curl_exec($ch);

        // Check for cURL errors
        if (curl_errno($ch)) {
            echo 'cURL error: ' . curl_error($ch) . "<br>";
            $success = false;
        }

        // Close cURL session and file pointer
        curl_close($ch);
        fclose($fp);

        // Check if download was successful
        if ($success) {
            // $this->updatestatus_downloadOrderTraveler($order_traveler_id, $filePath);

            $stmt = $this->conn->prepare("UPDATE `order_traveler` SET path_vouher = :path_vouher WHERE order_traveler_id = :order_traveler_id");
            $stmt->execute([
                'order_traveler_id' => $order_traveler_id,
                'path_vouher' => $filePath,
            ]);

            echo "Downloaded JTR Ticket to: " . $filePath . "<br>";
            return true;
        } else {
            echo "Failed to download voucher." . "<br>";
            $this->sendMessageNotiErrorLog($number_order . "-" . $order_traveler_id, "File Error", "Failed to download voucher.");
            // Optionally, remove the incomplete file
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            return false;
        }
    }

    public function downloadJTRTicket2($voucherUrl, $number_order, $order_traveler_id, $product, $traveler)
    {
        // Debugging: Print the voucher URL
        echo $voucherUrl . "<br>";

        // Define the download path
        $downloadPath = '/home/vhost/nooxs/api/fileall/' . $number_order . '/' . "e_ticket_" . $traveler['order_traveler_id'];

        // Create the directory if it does not exist
        if (!is_dir($downloadPath)) {
            if (!mkdir($downloadPath, 0777, true)) {
                echo "Failed to create directories: " . $downloadPath . "<br>";
                $this->sendMessageNotiErrorLog($number_order . "-" . $order_traveler_id, "Directory Error", "Failed to create or access directory: " . $downloadPath);
                return false;
            }
        }

        // Define the file name and path
        $fileName = $traveler['firstname'] . "_" . $traveler['lastname'] . "_" . $product['code_products'] . "_2" . ".pdf";
        $filePath = $downloadPath . '/' . $fileName;

        // Initialize cURL session
        $ch = curl_init($voucherUrl);
        $fp = fopen($filePath, 'wb');

        if ($fp === false) {
            echo "Failed to open file for writing: " . $filePath . "<br>";
            $this->sendMessageNotiErrorLog($number_order . "-" . $order_traveler_id, "Directory Error", "Failed to open file for writing: " . $filePath);
            return false;
        }

        // Set cURL options
        curl_setopt($ch, CURLOPT_FILE, $fp);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1); // Follow redirects if any

        // Execute the cURL session
        $success = curl_exec($ch);

        // Check for cURL errors
        if (curl_errno($ch)) {
            echo 'cURL error: ' . curl_error($ch) . "<br>";
            $success = false;
        }

        // Close cURL session and file pointer
        curl_close($ch);
        fclose($fp);

        // Check if download was successful
        if ($success) {
            // $this->updatestatus_downloadOrderTraveler($order_traveler_id, $filePath);

            $stmt = $this->conn->prepare("UPDATE `order_traveler` SET path_vouher2 = :path_vouher2 WHERE order_traveler_id = :order_traveler_id");
            $stmt->execute([
                'order_traveler_id' => $order_traveler_id,
                'path_vouher2' => $filePath,
            ]);

            echo "Downloaded JTR Ticket to: " . $filePath . "<br>";
            return true;
        } else {
            echo "Failed to download voucher." . "<br>";
            $this->sendMessageNotiErrorLog($number_order . "-" . $order_traveler_id, "File Error", "Failed to download voucher.");
            // Optionally, remove the incomplete file
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            return false;
        }
    }
    public function airaloOrder($token, $body)
    {
        try {
            $ch = curl_init();
            // URL สำหรับ API ของ Airalo
            //https://partners-api.airalo.com
            //sandbox-partners-api.airalo.com
            curl_setopt($ch, CURLOPT_URL, 'https://partners-api.airalo.com/v2/orders');
            // curl_setopt($ch, CURLOPT_URL, 'https://sandbox-partners-api.airalo.com/v2/orders');
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($body));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Accept: application/json',
                'Authorization: Bearer ' . $token,
            ]);

            $response = curl_exec($ch);
            // ตรวจสอบว่าการทำงานของ cURL สำเร็จหรือไม่
            if ($response === false) {
                throw new Exception("cURL Error: " . curl_error($ch));
            }
            curl_close($ch);
            $responseData = json_decode($response, true); // แก้ไขจาก son_decode เป็น json_decode
            $data = $responseData['data'] ?? null;
            if ($data) {
                return $data; // ส่งข้อมูล `sims` กลับถ้าการทำงานสำเร็จ
            } else {
                throw new Exception("API Error: Unexpected response structure.");
            }
        } catch (Exception $e) {
            // แสดงข้อความข้อผิดพลาด
            echo 'Error: ' . $e->getMessage();
            return null; // ส่งกลับ null ในกรณีที่เกิดข้อผิดพลาด
        }
    }
    public function airaloVoucher($token, $body, $order_traveler_id)
    {
        try {
            $ch = curl_init();
            //https://partners-api.airalo.com
            //sandbox-partners-api.airalo.com
            curl_setopt($ch, CURLOPT_URL, 'https://partners-api.airalo.com/v2/voucher/esim');
            // curl_setopt($ch, CURLOPT_URL, 'https://sandbox-partners-api.airalo.com/v2/voucher/esim');
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($body));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Accept: application/json',
                'Authorization: Bearer ' . $token,
            ]);
            $response = curl_exec($ch);
            // ตรวจสอบว่าการทำงานของ cURL สำเร็จหรือไม่
            if ($response === false) {
                throw new Exception("cURL Error: " . curl_error($ch));
            }
            $update = $this->conn->prepare("UPDATE order_traveler SET sim_status = ?, updated_at = NOW() WHERE order_traveler_id = ?");
            $update->execute([1, $order_traveler_id]);
            curl_close($ch);
            $responseData = json_decode($response, true); // แก้ไขจาก son_decode เป็น json_decode
            $data = $responseData['data'] ?? null;
            if ($data) {
                return $data; // ส่งข้อมูล `codes` กลับถ้าการทำงานสำเร็จ
            } else {
                throw new Exception("API Error: Unexpected response structure.");
            }
        } catch (Exception $e) {
            // แสดงข้อความข้อผิดพลาด
            echo 'Error: ' . $e->getMessage();
            return null; // ส่งกลับ null ในกรณีที่เกิดข้อผิดพลาด
        }
    }
    public function packageAiralo($id)
    {
        $sql = $this->conn->query("SELECT pk_id FROM `arl_packages` WHERE id = $id");
        $packageID = $sql->fetchAll(PDO::FETCH_ASSOC);
        return $packageID[0]['pk_id'];
    }
    public function airaloForm($order, $product, $traveler, $products_plans)
    {
        // ข้อมูลสำหรับการเข้าถึง token
        $bodyData = [
            // partners ----------------------------------------------------
            'client_id' => 'c7cad169eb3b1609aca8ff24cf6806be',
            'client_secret' => '6W1fpjzYh6gg3S8nuBCwtfP2mqHh8B8hseRKbYbv',
            'grant_type' => 'client_credentials'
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
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ airaloForm", "Failed to fetch token: " . $error);
        } else {
            curl_close($ch);
            $responseData = json_decode($response);
            if (!isset($responseData->data->access_token)) {
                $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ airaloForm", "Invalid token response from Airalo API.");
            }
            $token = $responseData->data->access_token;
        }
        // echo "traveler: " .$traveler. "<br>";
        // print_r($traveler);
        $sim_status = $traveler['sim_status'] ?? 0;
        // echo "sim_status: " . $sim_status . "<br>";
        $dataTypes = $traveler['type'];

        if ($dataTypes == 'sim') {
            $packageID = $this->packageAiralo($products_plans['airalo_plans_id']);
            if (!$packageID) {
                $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ airaloForm", "Invalid package ID for Airalo.");
            }
            $bodySIM = [
                'quantity' => 1,
                'package_id' => $packageID,
                'description' => ''
            ];
            // เรียกใช้ฟังก์ชัน airaloOrder
            $data = $this->airaloOrder($token, $bodySIM);
            if (!$data) {
                $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ airaloForm", "Failed to place Airalo order.");
            }
            if ($data) {
                $bodyVoucher = [
                    "vouchers" => [
                        [
                            "package_id" => $data['package_id'],
                            "quantity" => 1
                        ]
                    ]
                ];
                // เรียกใช้ฟังก์ชัน airaloVoucher
                $data2 = '';
                if($sim_status == 0) {
                    $data2 = $this->airaloVoucher($token, $bodyVoucher, $traveler['order_traveler_id']);
                }else{
                    $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ airaloForm", "Failed to retrieve Airalo voucher.");
                }
                // $data2 = $this->airaloVoucher($token, $bodyVoucher, $traveler['order_traveler_id']);
                if (!$data2) {
                    $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ airaloForm", "Failed to retrieve Airalo voucher.");
                }
                if ($data2) {
                    $code = implode(", ", $data2[0]['codes']);
                    $add = $this->conn->prepare("INSERT INTO arl_order_esim (order_traveler_id, order_sim_id, sim_id, iccid, order_code, codes, package_id, quantity, types, esim_type, qrcode, qrcode_url, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $add->execute([
                        $traveler['order_traveler_id'],
                        $data['id'],
                        $data['sims'][0]['id'],
                        $data['sims'][0]['iccid'],
                        $data['code'],
                        $code,
                        $data2[0]['package_id'],
                        count($data2[0]['codes']),
                        $data['type'],
                        $data['esim_type'],
                        $data['sims'][0]['qrcode'],
                        $data['sims'][0]['qrcode_url'],
                        date('Y-m-d H:i:s')
                    ]);
                    $addId = $this->conn->lastInsertId();
                    if ($addId) {
                        $no_jp = substr($order['number_order'], 2);
                        $numId = $this->mod_dri((int) $no_jp);
                        $this->downloadAiraloQrcode($data['sims'][0]['qrcode_url'], $numId, $traveler['order_traveler_id'], $data);
                        // ดึง products_id จาก order_traveler
                        $selProductsID = $this->conn->prepare("SELECT products_id FROM `order_traveler` WHERE order_traveler_id = ?");
                        $selProductsID->execute([$traveler['order_traveler_id']]);
                        $selProductsID = $selProductsID->fetch(PDO::FETCH_ASSOC);
                        // ดึง status_popular จาก products
                        if ($selProductsID) {
                            $selPopular = $this->conn->prepare("SELECT status_popular FROM `products` WHERE products_id = ?");
                            $selPopular->execute([$selProductsID['products_id']]);
                            $selPopular = $selPopular->fetch(PDO::FETCH_ASSOC);
                            // อัปเดต status_popular ถ้าข้อมูลถูกต้อง
                            if ($selPopular) {
                                $statusPopular = $selPopular['status_popular'] + 1;
                                $updatePopular = $this->conn->prepare("UPDATE `products` SET status_popular = ? WHERE products_id = ?");
                                $updatePopular->execute([$statusPopular, $selProductsID['products_id']]);
                            }
                            echo "successfully!" . "<br>";
                        }
                    }
                }
            }
        }
    }
    public function downloadAiraloQrcode($voucherUrl, $number_order, $order_traveler_id, $product)
    {
        // Debugging: Print the voucher URL
        echo "voucherUrl: " . $voucherUrl . "<br>";
        echo "number_order: " . $number_order . "<br>";
        echo "order_traveler_id: " . $order_traveler_id . "<br>";
        echo "product: " . $product['sims'][0]['iccid'] . "<br>";

        // Define the download path
        $downloadPath = '/home/vhost/nooxs/api/fileall/' . $number_order . '/' . "qrCode_ESIM" . $order_traveler_id;

        // Create the directory if it does not exist
        if (!is_dir($downloadPath)) {
            if (!mkdir($downloadPath, 0777, true)) {
                echo "Failed to create directories: " . $downloadPath . "<br>";
                return false;
            }
        }

        if (!is_dir($downloadPath) && !mkdir($downloadPath, 0777, true) && !is_dir($downloadPath)) {
            $this->sendMessageNotiErrorLog($number_order . "-" . $order_traveler_id, "เกิดข้อผิดพลาดที่ downloadAiraloQrcode", "Failed to create or access directory: " . $downloadPath);
            return false;
        }


        // Define the file name and path
        $fileName = $product['sims'][0]['iccid'] . ".png";
        $filePath = $downloadPath . '/' . $fileName;
        // Initialize cURL session
        $ch = curl_init($voucherUrl);
        $fp = fopen($filePath, 'wb');

        if ($fp === false) {
            echo "Failed to open file for writing: " . $filePath . "<br>";
            $this->sendMessageNotiErrorLog($number_order . "-" . $order_traveler_id, "เกิดข้อผิดพลาดที่ downloadAiraloQrcode", "Failed to open file for writing: " . $filePath);
            return false;
        }

        // Set cURL options
        curl_setopt($ch, CURLOPT_FILE, $fp);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1); // Follow redirects if any

        // Execute the cURL session
        $success = curl_exec($ch);

        // Check for cURL errors
        if (curl_errno($ch)) {
            echo 'cURL error: ' . curl_error($ch) . "<br>";
            $this->sendMessageNotiErrorLog($number_order . "-" . $order_traveler_id, "เกิดข้อผิดพลาดที่ downloadAiraloQrcode", "cURL Error");
            $success = false;
        }

        // Close cURL session and file pointer
        curl_close($ch);
        fclose($fp);

        // Check if download was successful
        if ($success) {
            $this->updatestatus_downloadOrderTraveler($order_traveler_id, $filePath);
            echo "Downloaded qrCode Esim to: " . $filePath . "<br>";
            return true;
        } else {
            echo "Failed to download voucher." . "<br>";
            $this->sendMessageNotiErrorLog($number_order . "-" . $order_traveler_id, "เกิดข้อผิดพลาดที่ downloadAiraloQrcode", "Failed to download voucher.");
            // Optionally, remove the incomplete file
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            return false;
        }
    }
    public function vacayOrderCreate($bodyData,$order_traveler_id)
    {
        // เริ่มต้นการตั้งค่า cURL
        $username = 'japanallpass';
        $password = '7OMfsItqcFV5nLX';
        // สร้าง Basic Auth header
        $authHeader = "Basic " . base64_encode("$username:$password");

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api-esim.vacay.asia/th/rest/V1/vacayapi/order/create');
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $bodyData);  // ส่งข้อมูลในฟอร์ม JSON
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // ตั้งค่า HTTP Headers รวมถึง Authorization และ Content-Type
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: $authHeader",
            "Content-Type: application/json",
        ]);
        $response = curl_exec($ch);
        $update = $this->conn->prepare("UPDATE order_traveler SET sim_status = ?, updated_at = NOW() WHERE order_traveler_id = ?");
        $update->execute([1, $order_traveler_id]);
        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);
            $this->sendMessageNotiErrorLog("Vacay Order Error", "API Error", "Failed to create order: " . $error);
            echo "3 err";
        } else {
            curl_close($ch);
            // echo 'OrderCreate: '.$response."\n";
            return $response;
        }
    }
    public function vacayForm($order, $product, $traveler, $products_plans)
    {
        // URL ของปลายทางที่คุณต้องการทำคำขอ
        $sql = $this->conn->prepare("SELECT * FROM `vc_packages` WHERE id = ?");
        $sql->execute([$product['id_api']]);
        $sql = $sql->fetch(PDO::FETCH_ASSOC);
        if (!$sql) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ vacayForm", "No package found for ID: " . $product['id_api']);
        }
        // ข้อมูลที่ต้องการส่งไปยัง API
        $refOrder = 'JAP' . $traveler['order_traveler_id'];
        $bodyData = json_encode([
            'customerId' => 11201,
            'interfaceName' => $sql['pk_id'],
            'refOrder' => $refOrder,
            'topupOrder' => ""
        ]);
        $data = '';
        $sim_status = $traveler['sim_status'] ?? 0;
        if($sim_status == 0) {
            $data = $this->vacayOrderCreate($bodyData,$traveler['order_traveler_id']);
        }else{
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ vacayForm", "Failed to retrieve Vacay voucher.");
        }
        // $data = $this->vacayOrderCreate($bodyData,$traveler['order_traveler_id']);
        if (!$data) {
            $this->sendMessageNotiErrorLog($order['number_order'], "เกิดข้อผิดพลาดที่ vacayForm", "Failed to create Vacay order.");
        }
        if ($data) {
            $Datas = json_decode($data);
            $add = $this->conn->prepare("INSERT INTO vc_order (order_id, order_traveler_id, orderId, refOrder, url, isVerified, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            $add->execute([
                $traveler['order_id'],
                $traveler['order_traveler_id'],
                $Datas->data->orderId,
                $refOrder,
                $Datas->data->url,
                $Datas->data->isVerified,
                1
            ]);
            $addId = $this->conn->lastInsertId();
            if ($addId) {
                $no_jp = substr($order['number_order'], 2);
                $numId = $this->mod_dri((int) $no_jp);
                $update = $this->conn->prepare("UPDATE vc_order SET number_order = ?, status = ?, updated_at = NOW() WHERE id = ?");
                $update->execute([$numId, 2, $addId]);
                $update1 = $this->conn->prepare("UPDATE order_traveler SET status_qrcode = ? WHERE order_traveler_id = ?");
                $update1->execute([1, $traveler['order_traveler_id']]);
                $popular = $product['status_popular'] + 1;
                $updatePopular = $this->conn->prepare("UPDATE products SET status_popular = ? WHERE products_id = ?");
                $updatePopular->execute([$popular, $product['products_id']]);
            }
        }
    }
	public function hotelsForm($order, $product, $traveler, $products_plans)
    {
		$products_plans_id= $traveler['products_plans_id'];
		$sql = "
		  SELECT
		  	pp.hotels_plans_id,
			hp.room_code,
			hp.category,
			hp.name,
			hp.type,
			hp.email,
			hp.phone_number,
			ot.check_In,
			ot.check_out,
			ot.number_guests,
			ot.price,
            hp.price as price_hotel
		  FROM order_traveler ot
		  JOIN products_plans pp ON ot.products_plans_id = pp.products_plans_id
		  JOIN hotel_plans hp ON pp.hotels_plans_id = hp.id
		  WHERE ot.products_plans_id = $products_plans_id
		";
		$query = $this->conn->query($sql);
		$data = $query->fetch(PDO::FETCH_ASSOC);
        $id_type = $data['type'];
        $sqlType = "
		  SELECT
            name
		  FROM hotel_type 
		  WHERE id = $id_type
		";
        $query2 = $this->conn->query($sqlType);
		$typeName = $query2->fetch(PDO::FETCH_ASSOC);
		if($order['status']>1){
			$payment = 1;
		}else{
			$payment = 0;
		};
		$customer_name = $traveler['firstname'].' '.$traveler['lastname'];
		$add = $this->conn->prepare("INSERT INTO hote_order (order_id, hotel_plans_id, number_order, hotel_id, room_code, customer_name, category, room_name, email, phone_number, check_in, check_out, guests, price, payment, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $add->execute([
            $order['order_id'],
            $traveler['hotel_plans_id'],
            $order['number_order'],
            $traveler['hotel_id'],
            $data['room_code'],
            $customer_name,
            $data['category'],
            $typeName,
            $order['email'],
            $order['phone_number'],
            $traveler['check_In'],
            $traveler['check_out'],
            $traveler['number_guests'],
            $data['price_hotel'],
            $payment
        ]);
        $update = $this->conn->prepare("UPDATE `order` SET status = ?, updated_at = NOW() WHERE order_id = ?");
        $update->execute([4, $order['order_id']]);
    }
}

$processor = new OrderProcessor();
$processor->processOrders();
