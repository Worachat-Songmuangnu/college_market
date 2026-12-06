<?php

session_start();
include "db.php";

// ตรวจสอบว่า Login แล้วหรือไม่
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// ตรวจสอบว่าเป็น Admin หรือไม่
if ($_SESSION["role"] != "admin") {
    die("คุณไม่มีสิทธิ์ลบสินค้า");
}

// รับรหัสสินค้า
$product_id = $_GET["product_id"] ?? 0;

if ($product_id <= 0) {
    die("ไม่พบรหัสสินค้า");
}

// ลบสินค้า
$sql = "DELETE FROM products WHERE product_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);

if ($stmt->execute()) {
    header("Location: admin.php");
    exit();
} else {
    echo "ไม่สามารถลบสินค้าได้";
}

?>