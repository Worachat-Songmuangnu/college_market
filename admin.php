<?php
session_start();
include "db.php";

/* ตรวจสอบว่าล็อกอินหรือยัง */
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

/* ตรวจสอบสิทธิ์ Admin */
if ($_SESSION["role"] != "admin") {
    die("คุณไม่มีสิทธิ์เข้าหน้านี้");
}


/* =========================
   นับจำนวนข้อมูล
   ========================= */

/* จำนวนสินค้า */
$product_count = $conn->query(
    "SELECT COUNT(*) AS total FROM products"
)->fetch_assoc()['total'];

/* จำนวนคำสั่งซื้อ */
$order_count = $conn->query(
    "SELECT COUNT(*) AS total FROM orders"
)->fetch_assoc()['total'];

/* จำนวนสมาชิก */
$user_count = $conn->query(
    "SELECT COUNT(*) AS total FROM users"
)->fetch_assoc()['total'];


/* =========================
   ดึงข้อมูลสินค้า
   ========================= */

$sql = "SELECT
            products.product_id,
            products.product_name,
            products.price,
            products.quantity,
            categories.category_name,
            users.name
        FROM products
        INNER JOIN categories
            ON products.category_id = categories.category_id
        INNER JOIN users
            ON products.user_id = users.user_id
        ORDER BY products.product_id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="th">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>ระบบผู้ดูแลระบบ</title>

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

.admin-btn {
    background: #ff9800 !important;
    color: white;
}

.logout-btn {
    background: #f44336 !important;
    color: white;
}


/* =========================
   ส่วนหัว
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
   ตารางสินค้า
   ========================= */

.table-container {
    background: white;
    margin: 20px auto;
    padding: 25px;
    width: 95%;
    max-width: 1200px;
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
   ปุ่มจัดการ
   ========================= */

.edit-btn {
    background: #2196f3;
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
}

.delete-btn {
    background: #f44336;
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
}

.edit-btn:hover {
    background: #1976d2;
}

.delete-btn:hover {
    background: #d32f2f;
}

.add-product {
    text-align: center;
    margin: 20px;
}

.add-product a {
    text-decoration: none;
}

.add-product button {
    background: #4caf50;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
}

.add-product button:hover {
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

    <h1>👨‍💼 ระบบผู้ดูแลระบบ</h1>

    <p>
        จัดการสินค้าและคำสั่งซื้อของตลาดออนไลน์วิทยาลัย
    </p>

</div>


<!-- =========================
     Dashboard
     ========================= -->

<div class="dashboard">


    <!-- จำนวนสินค้า -->

    <div class="dashboard-card">

        <div class="icon">
            📦
        </div>

        <h3>
            สินค้าทั้งหมด
        </h3>

        <p class="number">
            <?php echo $product_count; ?>
        </p>

    </div>


    <!-- จำนวนคำสั่งซื้อ -->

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


    <!-- จำนวนสมาชิก -->

    <div class="dashboard-card">

        <div class="icon">
            👥
        </div>

        <h3>
            สมาชิกทั้งหมด
        </h3>

        <p class="number">
            <?php echo $user_count; ?>
        </p>

    </div>


</div>


<!-- =========================
     ปุ่มเพิ่มสินค้า
     ========================= -->

<div class="add-product">

    <a href="add_product.php">

        <button>
            ➕ เพิ่มสินค้าใหม่
        </button>

    </a>

</div>


<!-- =========================
     ตารางจัดการสินค้า
     ========================= -->

<div class="table-container">

    <h2>
        📦 รายการสินค้า
    </h2>


    <table>

        <tr>

            <th>รหัส</th>

            <th>สินค้า</th>

            <th>หมวดหมู่</th>

            <th>ราคา</th>

            <th>จำนวน</th>

            <th>จัดการ</th>

        </tr>


        <?php

        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {

        ?>

        <tr>

            <td>
                <?php echo $row['product_id']; ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['product_name']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['category_name']); ?>
            </td>

            <td>
                <?php echo number_format($row['price'], 2); ?> บาท
            </td>

            <td>
                <?php echo $row['quantity']; ?> ชิ้น
            </td>

            <td>

                <a
                    href="edit_product.php?product_id=<?php echo $row['product_id']; ?>"
                >

                    <button class="edit-btn">
                        ✏️ แก้ไข
                    </button>

                </a>


                <a
                    href="delete_product.php?product_id=<?php echo $row['product_id']; ?>"
                    onclick="return confirm('ต้องการลบสินค้านี้หรือไม่?');"
                >

                    <button class="delete-btn">
                        🗑️ ลบ
                    </button>

                </a>

            </td>

        </tr>

        <?php

            }

        } else {

        ?>

        <tr>

            <td colspan="6">
                ยังไม่มีสินค้า
            </td>

        </tr>

        <?php

        }

        ?>

    </table>

</div>


</body>

</html>