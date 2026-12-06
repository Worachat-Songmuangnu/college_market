<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$order_id = $_GET["order_id"] ?? 0;

if ($order_id <= 0) {
    die("ไม่พบหมายเลขคำสั่งซื้อ");
}

// ดึงข้อมูลคำสั่งซื้อ
$sql = "SELECT *
        FROM orders
        WHERE order_id = ? AND user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();

$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) {
    die("ไม่พบคำสั่งซื้อนี้");
}

// ดึงรายละเอียดสินค้า
$sql = "SELECT
            order_details.quantity,
            order_details.price,
            products.product_name
        FROM order_details
        INNER JOIN products
        ON order_details.product_id = products.product_id
        WHERE order_details.order_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();

$details = $stmt->get_result();

$status_text = [
    "pending" => "⏳ รอดำเนินการ",
    "paid" => "💰 ชำระเงินแล้ว",
    "shipping" => "🚚 กำลังจัดส่ง",
    "completed" => "✅ สำเร็จ",
    "cancelled" => "❌ ยกเลิก"
];

$status = $status_text[$order["status"]] ?? $order["status"];
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายละเอียดคำสั่งซื้อ</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            margin: 0;
        }

        .navbar {
            background: #2563eb;
            color: white;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 20px;
            font-weight: bold;
        }

        .menu a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
            background: rgba(255,255,255,0.15);
            padding: 8px 12px;
            border-radius: 8px;
        }

        .container {
            width: 90%;
            max-width: 900px;
            margin: 40px auto;
        }

        .box {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        h1 {
            margin-top: 0;
        }

        .info {
            line-height: 1.8;
            font-size: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f1f5f9;
        }

        .total {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
        }

        .status {
            display: inline-block;
            background: #e0f2fe;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
        }

        .back {
            display: inline-block;
            margin-top: 15px;
            background: #64748b;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="navbar">

    <div class="logo">
        🛒 ตลาดออนไลน์วิทยาลัย
    </div>

    <div class="menu">
        <a href="index.php">🏠 หน้าหลัก</a>
        <a href="orders.php">📋 คำสั่งซื้อของฉัน</a>
        <a href="logout.php">🚪 ออกจากระบบ</a>
    </div>

</div>

<div class="container">

    <div class="box">

        <h1>🧾 รายละเอียดคำสั่งซื้อ</h1>

        <div class="info">
            <strong>เลขที่คำสั่งซื้อ:</strong>
            #<?php echo $order["order_id"]; ?>
            <br>

            <strong>วันที่สั่งซื้อ:</strong>
            <?php echo $order["order_date"]; ?>
            <br>

            <strong>สถานะ:</strong>
            <span class="status">
                <?php echo $status; ?>
            </span>
        </div>

    </div>


    <div class="box">

        <h2>📦 รายการสินค้า</h2>

        <table>

            <tr>
                <th>สินค้า</th>
                <th>จำนวน</th>
                <th>ราคาต่อชิ้น</th>
                <th>รวม</th>
            </tr>

            <?php while ($item = $details->fetch_assoc()) { ?>

            <tr>

                <td>
                    <?php echo htmlspecialchars($item["product_name"]); ?>
                </td>

                <td>
                    <?php echo $item["quantity"]; ?>
                </td>

                <td>
                    <?php echo number_format($item["price"], 2); ?> บาท
                </td>

                <td>
                    <?php
                    echo number_format(
                        $item["quantity"] * $item["price"],
                        2
                    );
                    ?> บาท
                </td>

            </tr>

            <?php } ?>

        </table>

        <div class="total">
            💰 ยอดรวมทั้งหมด:
            <?php echo number_format($order["total_price"], 2); ?>
            บาท
        </div>

        <a href="orders.php" class="back">
            ← กลับไปหน้าคำสั่งซื้อ
        </a>

    </div>

</div>

</body>
</html>