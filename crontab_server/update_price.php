<?php
// PDO
// $servername = "10.100.100.100";
$servername = "192.168.100.100";
$username = "nooxs";
$password = "9042thas";
$database = "nooxs_new";

// $servername = "localhost";
// $username = "root";
// $password = "";
// $database = "nooxs_new";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully ";

    // เรียกใช้ตัวแปร $price และใช้ตัวแปร $stmt แทน
    $price = $conn->query("SELECT * FROM currency_uob where currency_id = 1");
    $usepricers = $price->fetchAll(PDO::FETCH_ASSOC); // เปลี่ยน $stmt เป็น $price
    // เรียกใช้ตัวแปร $price และใช้ตัวแปร $stmt แทน
    $price1 = $conn->query("SELECT * FROM currency_uob where currency_id = 2");
    $usepricers1 = $price1->fetchAll(PDO::FETCH_ASSOC); // เปลี่ยน $stmt เป็น $price

    echo "Price: " . $usepricers[0]['price_thb'] . "<br>";
    date_default_timezone_set('Asia/Bangkok');
    $current_datetime = date('Y-m-d H:i:s', time());
    $Y = date("Y");
    $M = date("m");
    $tableName = "log_price_" . $Y . "_" . $M;

    $query = "SHOW TABLES LIKE '" . $tableName . "'";
    $stmt = $conn->prepare($query);
    $stmt->execute();

    $result = $stmt->fetchAll();
    if (count($result) == 0) {
        $sql = "CREATE TABLE `$tableName` (
                    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    products_id INT(11) NOT NULL,
					products_plans_id INT(11) NOT NULL,
                    original_amount INT(11) NOT NULL,
                    usd_price DECIMAL(10,2) NOT NULL,
                    initial_price DECIMAL(10,2) NOT NULL,
                    price DECIMAL(10,2) NOT NULL,
                    created_at DATETIME NOT NULL,
                    updated_at DATETIME NOT NULL
                )";

        // สร้างตาราง
        $conn->exec($sql);
        echo "Table `$tableName` created successfully";
    }

    $stmt = $conn->query("SELECT * FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $discount1 = 0;
    foreach ($products as $item) {
        if($item['group_product_id'] != null){
            $stmt = $conn->prepare("SELECT * FROM main_categories WHERE group_product_id = :group_product_id");
            $stmt->execute([':group_product_id' => $item['group_product_id']]);
            $groupProduct = $stmt1->fetchAll(PDO::FETCH_ASSOC);
            $discount1 = $groupProduct[0]['discount'];
        }else {
            $discount1 = 0;
        }
        $products_id = $item['products_id'];
        // สมมติว่าเราต้องการแสดงข้อมูลจาก group_product
        $discount = $discount1 / 100;
        echo "discount: " . $discount . "<br>";

        if($item['products_id'] == 24){
            $percent = 0.02;
        }else{
            $percent = 0.025;
        }
        $stmt = $conn->prepare("SELECT * FROM products_main_categories WHERE products_id = :products_id");
        $stmt->execute([':products_id' => $item['products_id']]);
        $products_main_categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $num_rows = count($products_main_categories);

        if ($num_rows > 0) {
            $percent = $products_main_categories[0]['discount'] / 100;
            echo "products_main_categories_discount: " . $percent . "<br>";
        }


        $stmt = $conn->prepare("SELECT * FROM products_plans WHERE products_id = :products_id");
        $stmt->execute([':products_id' => $item['products_id']]);
        $products_plans = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($products_plans as $item) {
            // ราคา เงิน เย็น
            $original_amount = $item['original_amount'];
            // ราคา เงิน USD
            $usd_price = $item['usd_price'];

            $price = $item['price'];

            if($original_amount != 0){
                $initial_price = $original_amount * $usepricers[0]['price_thb'];
            }
            if($usd_price != 0.00){
                $initial_price = $usd_price * $usepricers1[0]['price_thb'];
            }

            $priceA = $initial_price * $percent;
            $priceB = $initial_price - $priceA;
            $products_plans_id = $item['products_plans_id'];

            $updateStmt = $conn->prepare("UPDATE products_plans SET initial_price = :initial_price, updated_at = :updated_at  WHERE products_plans_id = :products_plans_id ");
			$updateStmt->execute([':initial_price' => $priceB, ':updated_at' => $current_datetime, ':products_plans_id' => $products_plans_id]);

            $insertSql = "INSERT INTO $tableName (products_id, products_plans_id, original_amount, usd_price, initial_price, price, created_at, updated_at)
                      VALUES (:products_id,:products_plans_id, :original_amount, :usd_price, :initial_price, :price, :created_at, :updated_at)";

            $insertStmt = $conn->prepare($insertSql);
            $insertStmt->execute([
                ':products_id' => $products_id,
				':products_plans_id' => $products_plans_id,
                ':original_amount' => $original_amount,
                ':usd_price' => $usd_price,
                ':initial_price' => $priceB,
                ':price' => $price,
                ':created_at' => $current_datetime,
                ':updated_at' => $current_datetime,
            ]);
        }
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
