<?php
session_start();
include "db.php";

/* ตรวจสอบการเข้าสู่ระบบ */
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

/* ตรวจสอบสิทธิ์ Admin */
if ($_SESSION["role"] != "admin") {
    die("คุณไม่มีสิทธิ์เข้าหน้านี้");
}


/* =========================
   เปลี่ยนสถานะคำสั่งซื้อ
   ========================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $order_id = $_POST["order_id"];
    $status = $_POST["status"];

    $sql = "UPDATE orders
            SET status = ?
            WHERE order_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $order_id);
    $stmt->execute();
}


/* =========================
   นับจำนวนคำสั่งซื้อ
   ========================= */

$order_count = $conn->query(
    "SELECT COUNT(*) AS total FROM orders"
)->fetch_assoc()['total'];

$pending_count = $conn->query(
    "SELECT COUNT(*) AS total FROM orders WHERE status = 'pending'"
)->fetch_assoc()['total'];

$completed_count = $conn->query(
    "SELECT COUNT(*) AS total FROM orders WHERE status = 'completed'"
)->fetch_assoc()['total'];


/* =========================
   ดึงข้อมูลคำสั่งซื้อ
   ========================= */

$sql = "SELECT
            orders.order_id,
            orders.order_date,
            orders.total_price,
            orders.status,
            users.name,
            users.email
        FROM orders
        INNER JOIN users
            ON orders.user_id = users.user_id
        ORDER BY orders.order_id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="th">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>จัดการคำสั่งซื้อ</title>

<style>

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
   เมนู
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

.admin-btn {
    background: #ff9800 !important;
    color: white;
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
    padding: 35px 20px 15px;
}

.header h1 {
    margin: 0 0 10px;
}

.header p {
    color: #666;
}


/* =========================
   Dashboard
   ========================= */

.dashboard {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
    padding: 20px;
}

.dashboard-card {
    background: white;
    width: 220px;
    padding: 25px;
    text-align: center;
    border-radius: 15px;
    box-shadow: 0 3px 10px #ddd;
}

.dashboard-card .icon {
    font-size: 40px;
}

.dashboard-card h3 {
    margin: 10px 0;
}

.dashboard-card .number {
    font-size: 30px;
    font-weight: bold;
    margin: 0;
}


/* =========================
   ตารางคำสั่งซื้อ
   ========================= */

.table-container {
    background: white;
    margin: 20px auto;
    padding: 25px;
    width: 95%;
    max-width: 1250px;
    border-radius: 15px;
    box-shadow: 0 3px 10px #ddd;
    overflow-x: auto;
}

.table-container h2 {
    margin-top: 0;
    text-align: center;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #eeeeee;
    padding: 12px;
}

td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

tr:hover {
    background: #f9f9f9;
}


/* =========================
   สถานะ
   ========================= */

.status-form {
    display: flex;
    justify-content: center;
    gap: 5px;
}

.status-form select {
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

.save-btn {
    background: #4caf50;
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
}

.save-btn:hover {
    background: #388e3c;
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

    table {
        font-size: 13px;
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
        👨‍💼 ตลาดออนไลน์วิทยาลัย
    </div>

    <div class="menu">

        <a href="index.php">
            <button>🏠 หน้าหลัก</button>
        </a>

        <a href="admin.php">
            <button class="admin-btn">
                📦 จัดการสินค้า
            </button>
        </a>

        <a href="admin_orders.php">
            <button>
                📋 จัดการคำสั่งซื้อ
            </button>
        </a>

        <a href="add_product.php">
            <button>
                ➕ เพิ่มสินค้า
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

    <h1>📋 จัดการคำสั่งซื้อ</h1>

    <p>
        ตรวจสอบและเปลี่ยนสถานะคำสั่งซื้อของลูกค้า
    </p>

</div>


<!-- =========================
     Dashboard
     ========================= -->

<div class="dashboard">


    <div class="dashboard-card">

        <div class="icon">
            📋
        </div>

        <h3>
            คำสั่งซื้อทั้งหมด
        </h3>

        <p class="number">
            <?php echo $order_count; ?>
        </p>

    </div>


    <div class="dashboard-card">

        <div class="icon">
            ⏳
        </div>

        <h3>
            รอดำเนินการ
        </h3>

        <p class="number">
            <?php echo $pending_count; ?>
        </p>

    </div>


    <div class="dashboard-card">

        <div class="icon">
            ✅
        </div>

        <h3>
            สำเร็จแล้ว
        </h3>

        <p class="number">
            <?php echo $completed_count; ?>
        </p>

    </div>

</div>


<!-- =========================
     ตารางคำสั่งซื้อ
     ========================= -->

<div class="table-container">

    <h2>
        🛒 รายการคำสั่งซื้อ
    </h2>


    <table>

        <tr>

            <th>รหัสคำสั่งซื้อ</th>

            <th>ผู้ซื้อ</th>

            <th>อีเมล</th>

            <th>วันที่สั่งซื้อ</th>

            <th>ยอดรวม</th>

            <th>สถานะ</th>

            <th>จัดการ</th>

        </tr>


        <?php

        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {

        ?>

        <tr>

            <td>
                #<?php echo $row['order_id']; ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['name']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['email']); ?>
            </td>

            <td>
                <?php echo $row['order_date']; ?>
            </td>

            <td>
                <?php echo number_format($row['total_price'], 2); ?> บาท
            </td>

            <td>

                <?php

                $status_text = [
                    "pending" => "⏳ รอดำเนินการ",
                    "paid" => "💰 ชำระเงินแล้ว",
                    "shipping" => "🚚 กำลังจัดส่ง",
                    "completed" => "✅ สำเร็จ",
                    "cancelled" => "❌ ยกเลิก"
                ];

                echo $status_text[$row['status']] ?? $row['status'];

                ?>

            </td>

            <td>

                <form method="POST" class="status-form">

                    <input
                        type="hidden"
                        name="order_id"
                        value="<?php echo $row['order_id']; ?>"
                    >

                    <select name="status">

                        <option value="pending"
                            <?php if ($row['status'] == 'pending') echo 'selected'; ?>>
                            รอดำเนินการ
                        </option>

                        <option value="paid"
                            <?php if ($row['status'] == 'paid') echo 'selected'; ?>>
                            ชำระเงินแล้ว
                        </option>

                        <option value="shipping"
                            <?php if ($row['status'] == 'shipping') echo 'selected'; ?>>
                            กำลังจัดส่ง
                        </option>

                        <option value="completed"
                            <?php if ($row['status'] == 'completed') echo 'selected'; ?>>
                            สำเร็จ
                        </option>

                        <option value="cancelled"
                            <?php if ($row['status'] == 'cancelled') echo 'selected'; ?>>
                            ยกเลิก
                        </option>

                    </select>

                    <button type="submit" class="save-btn">
                        💾 บันทึก
                    </button>

                </form>

            </td>

        </tr>

        <?php

            }

        } else {

        ?>

        <tr>

            <td colspan="7">
                ยังไม่มีคำสั่งซื้อ
            </td>

        </tr>

        <?php

        }

        ?>

    </table>

</div>


</body>

</html>