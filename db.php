<?php

// ค่าเชื่อมต่อ DB อยู่ใน config.php (ไม่ขึ้น GitHub) ถ้าไม่มีจะใช้ค่า XAMPP บนเครื่อง
$cfg = file_exists(__DIR__ . "/config.php")
    ? require __DIR__ . "/config.php"
    : ["host" => "localhost", "user" => "root", "pass" => "", "name" => "college_market", "port" => 3306];

$conn = new mysqli($cfg["host"], $cfg["user"], $cfg["pass"], $cfg["name"], $cfg["port"]);

if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>
