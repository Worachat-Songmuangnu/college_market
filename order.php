<?php

session_start();
include "db.php";

// ตรวจสอบว่ามีผู้ใช้เข้าสู่ระบบหรือไม่
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// ผู้ใช้ที่เข้าสู่ระบบ
$user_id = $_SESSION["user_id"];

// รับรหัสสินค้า
$product_id = $_GET['product_id'] ?? 0;

// ค้นหาสินค้า
$sql = "SELECT * FROM products WHERE product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();

$result = $stmt->get_result();
$product = $result->fetch_assoc();

// ตรวจสอบสินค้า
if (!$product) {
    die("ไม่พบสินค้านี้");
}

// ตรวจสอบจำนวนสินค้า
if ($product['quantity'] <= 0) {
    die("สินค้าหมด");
}

// ราคาสินค้า
$total_price = $product['price'];

// สร้างคำสั่งซื้อ
$sql = "INSERT INTO orders (user_id, total_price, status)
        VALUES (?, ?, 'pending')";

$stmt = $conn->prepare($sql);
$stmt->bind_param("id", $user_id, $total_price);
$stmt->execute();

$order_id = $conn->insert_id;

// เพิ่มรายละเอียดคำสั่งซื้อ
$sql = "INSERT INTO order_details
        (order_id, product_id, quantity, price)
        VALUES (?, ?, 1, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iid", $order_id, $product_id, $product['price']);
$stmt->execute();

// ลดจำนวนสินค้า
$sql = "UPDATE products
        SET quantity = quantity - 1
        WHERE product_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();

?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>สั่งซื้อสำเร็จ</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background: #f5f5f5;
        }

        .box {
            background: white;
            padding: 30px;
            max-width: 500px;
            margin: auto;
            border-radius: 15px;
            box-shadow: 0 2px 10px #ccc;
        }

        button {
            padding: 10px 20px;
            margin-top: 20px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="box">

    <h1>✅ สั่งซื้อสำเร็จ</h1>

    <h2><?php echo $product['product_name']; ?></h2>

    <p>
        ราคา <?php echo $product['price']; ?> บาท
    </p>

    <p>
        หมายเลขคำสั่งซื้อ:
        <strong>#<?php echo $order_id; ?></strong>
    </p>

    <a href="index.php">
        <button>กลับไปหน้าสินค้า</button>
    </a>

</div>

</body>
</html>