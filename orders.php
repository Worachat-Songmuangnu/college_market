<?php
session_start();
include "db.php";

/* =========================
   ตรวจสอบการเข้าสู่ระบบ
   ========================= */

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];


/* =========================
   ดึงคำสั่งซื้อของผู้ใช้
   ========================= */

$sql = "SELECT
            orders.order_id,
            orders.order_date,
            orders.total_price,
            orders.status,
            products.product_name,
            order_details.quantity,
            order_details.price
        FROM orders
        INNER JOIN order_details
            ON orders.order_id = order_details.order_id
        INNER JOIN products
            ON order_details.product_id = products.product_id
        WHERE orders.user_id = ?
        ORDER BY orders.order_id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="th">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>คำสั่งซื้อของฉัน</title>

<style>

/* =========================
   พื้นฐาน
   ========================= */

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f5f7fb;
    color: #333;
}


/* =========================
   เมนูด้านบน
   ========================= */

.navbar {
    background: white;
    padding: 15px 30px;
    box-shadow: 0 2px 8px #ddd;

    display: flex;
    justify-content: space-between;
    align-items: center;

    flex-wrap: wrap;
    gap: 10px;
}

.logo {
    font-size: 22px;
    font-weight: bold;
}

.menu {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.menu a {
    text-decoration: none;
}

.menu button {
    border: none;
    padding: 10px 15px;
    border-radius: 8px;
    cursor: pointer;
    background: #eeeeee;
    font-size: 14px;
}

.menu button:hover {
    background: #dddddd;
}

.logout-btn {
    background: #f44336 !important;
    color: white;
}


/* =========================
   หัวข้อ
   ========================= */

.header {
    text-align: center;
    padding: 35px 20px 20px;
}

.header h1 {
    margin: 0 0 10px;
}

.header p {
    color: #666;
}


/* =========================
   กล่องคำสั่งซื้อ
   ========================= */

.orders-container {
    width: 95%;
    max-width: 1000px;
    margin: 0 auto 40px;
}


/* =========================
   Order Card
   ========================= */

.order-card {
    background: white;
    padding: 25px;
    margin-bottom: 20px;

    border-radius: 15px;

    box-shadow: 0 3px 10px #ddd;
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;

    flex-wrap: wrap;
    gap: 10px;

    border-bottom: 1px solid #ddd;
    padding-bottom: 15px;
    margin-bottom: 15px;
}

.order-header h2 {
    margin: 0;
    font-size: 20px;
}

.order-date {
    color: #777;
    font-size: 14px;
}


/* =========================
   สถานะ
   ========================= */

.status {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 14px;
}


/* =========================
   รายละเอียดสินค้า
   ========================= */

.product-info {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 10px;
    margin-top: 10px;
}

.product-info p {
    margin: 7px 0;
}


/* =========================
   ราคา
   ========================= */

.total {
    text-align: right;
    font-size: 20px;
    font-weight: bold;

    margin-top: 20px;
    padding-top: 15px;

    border-top: 1px solid #ddd;
}


/* =========================
   ปุ่มกลับหน้าหลัก
   ========================= */

.back {
    text-align: center;
    margin: 30px;
}

.back a {
    text-decoration: none;
}

.back button {
    background: #2196f3;
    color: white;

    border: none;
    padding: 12px 20px;

    border-radius: 8px;
    cursor: pointer;
}

.back button:hover {
    background: #1976d2;
}


/* =========================
   ไม่มีคำสั่งซื้อ
   ========================= */

.no-order {
    background: white;
    text-align: center;

    padding: 50px 20px;

    border-radius: 15px;
    box-shadow: 0 3px 10px #ddd;
}

.no-order h2 {
    font-size: 24px;
}


/* =========================
   Responsive
   ========================= */

@media (max-width: 700px) {

    .navbar {
        justify-content: center;
    }

    .logo {
        width: 100%;
        text-align: center;
    }

    .order-header {
        flex-direction: column;
        align-items: flex-start;
    }

}

</style>

</head>


<body>


<!-- =========================
     เมนูด้านบน
     ========================= -->

<div class="navbar">

    <div class="logo">
        🛒 ตลาดออนไลน์วิทยาลัย
    </div>


    <div class="menu">

        <a href="index.php">
            <button>
                🏠 หน้าหลัก
            </button>
        </a>


        <a href="orders.php">
            <button>
                📋 คำสั่งซื้อของฉัน
            </button>
        </a>


        <a href="logout.php">
            <button class="logout-btn">
                🚪 ออกจากระบบ
            </button>
        </a>

    </div>

</div>


<!-- =========================
     หัวข้อ
     ========================= -->

<div class="header">

    <h1>
        📋 คำสั่งซื้อของฉัน
    </h1>

    <p>
        ตรวจสอบรายการสินค้าและสถานะคำสั่งซื้อของคุณ
    </p>

</div>


<!-- =========================
     รายการคำสั่งซื้อ
     ========================= -->

<div class="orders-container">


<?php

if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {


        /* =========================
           แปลงสถานะเป็นภาษาไทย
           ========================= */

        $status_text = "";

        switch ($row["status"]) {

            case "pending":
                $status_text = "⏳ รอดำเนินการ";
                break;

            case "paid":
                $status_text = "💰 ชำระเงินแล้ว";
                break;

            case "shipping":
                $status_text = "🚚 กำลังจัดส่ง";
                break;

            case "completed":
                $status_text = "✅ สำเร็จ";
                break;

            case "cancelled":
                $status_text = "❌ ยกเลิก";
                break;

            default:
                $status_text = $row["status"];
        }

?>


<!-- =========================
     Order Card
     ========================= -->

<div class="order-card">


    <div class="order-header">

        <h2>
            🛒 คำสั่งซื้อ #<?php echo $row["order_id"]; ?>
        </h2>


        <div class="order-date">

            วันที่สั่งซื้อ:
            <?php echo $row["order_date"]; ?>

        </div>

    </div>


    <!-- สถานะ -->

    <p>

        <strong>
            สถานะ:
        </strong>

        <span class="status">

            <?php echo $status_text; ?>

        </span>

    </p>


    <!-- รายละเอียดสินค้า -->

    <div class="product-info">

        <p>

            <strong>
                สินค้า:
            </strong>

            <?php echo htmlspecialchars($row["product_name"]); ?>

        </p>


        <p>

            <strong>
                จำนวน:
            </strong>

            <?php echo $row["quantity"]; ?> ชิ้น

        </p>


        <p>

            <strong>
                ราคาต่อชิ้น:
            </strong>

            <?php echo number_format($row["price"], 2); ?> บาท

        </p>

    </div>


    <!-- ยอดรวม -->

    <div class="total">

        ยอดรวม:
        <?php echo number_format($row["total_price"], 2); ?>
        บาท

    </div>


</div>


<?php

    }

} else {

?>


<!-- =========================
     ยังไม่มีคำสั่งซื้อ
     ========================= -->

<div class="no-order">

    <h2>
        🛒 ยังไม่มีคำสั่งซื้อ
    </h2>

    <p>
        ไปเลือกซื้อสินค้าจากตลาดออนไลน์วิทยาลัยกันเลย
    </p>

</div>


<?php

}

?>


</div>


<!-- =========================
     ปุ่มกลับหน้าหลัก
     ========================= -->

<div class="back">

    <a href="index.php">

        <button>
            🏠 กลับหน้าหลัก
        </button>

    </a>

</div>


</body>

</html>