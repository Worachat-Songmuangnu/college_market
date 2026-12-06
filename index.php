<?php
session_start();
include "db.php";

// รับค่าค้นหา
$search = $_GET["search"] ?? "";

// รับค่าหมวดหมู่
$category_id = $_GET["category_id"] ?? "";

// ดึงหมวดหมู่
$category_sql = "SELECT * FROM categories ORDER BY category_id ASC";
$category_result = $conn->query($category_sql);

// ค้นหาสินค้า
$sql = "SELECT products.*, categories.category_name
        FROM products
        INNER JOIN categories
        ON products.category_id = categories.category_id
        WHERE 1=1";

if ($search != "") {
    $sql .= " AND products.product_name LIKE ?";
}

if ($category_id != "") {
    $sql .= " AND products.category_id = ?";
}

$sql .= " ORDER BY products.product_id DESC";

$stmt = $conn->prepare($sql);

if ($search != "" && $category_id != "") {

    $search_text = "%" . $search . "%";

    $stmt->bind_param(
        "si",
        $search_text,
        $category_id
    );

} elseif ($search != "") {

    $search_text = "%" . $search . "%";

    $stmt->bind_param(
        "s",
        $search_text
    );

} elseif ($category_id != "") {

    $stmt->bind_param(
        "i",
        $category_id
    );
}

$stmt->execute();
$result = $stmt->get_result();

$is_login = isset($_SESSION["user_id"]);
$is_admin = $is_login && $_SESSION["role"] == "admin";
?>

<!DOCTYPE html>
<html lang="th">

<head>

<meta charset="UTF-8">

<title>ตลาดออนไลน์วิทยาลัย</title>

<style>

body {
    font-family: Arial, sans-serif;
    background: #f5f7fb;
    margin: 0;
}

/* Navbar */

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
    margin-left: 10px;
    background: rgba(255,255,255,0.15);
    padding: 8px 12px;
    border-radius: 8px;
}

/* Container */

.container {
    width: 90%;
    max-width: 1200px;
    margin: 30px auto;
}

h1 {
    text-align: center;
}

/* Search */

.search-box {
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}

.search-form {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.search-form input,
.search-form select {
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
}

.search-form input {
    flex: 1;
    min-width: 200px;
}

.search-form select {
    min-width: 180px;
}

.search-button {
    background: #2563eb;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
}

.reset-button {
    background: #64748b;
    color: white;
    text-decoration: none;
    padding: 12px 20px;
    border-radius: 8px;
}

/* Products */

.products {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
}

.product-card {
    background: white;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.product-card h3 {
    margin-top: 0;
}

.category {
    color: #64748b;
    font-size: 14px;
}

.price {
    color: #2563eb;
    font-size: 20px;
    font-weight: bold;
}

.stock {
    margin: 10px 0;
}

.order-button {
    display: block;
    text-align: center;
    background: #16a34a;
    color: white;
    text-decoration: none;
    padding: 10px;
    border-radius: 8px;
}

.out {
    color: #dc2626;
    font-weight: bold;
}

.no-product {
    text-align: center;
    background: white;
    padding: 40px;
    border-radius: 15px;
}

</style>

</head>

<body>

<!-- Navbar -->

<div class="navbar">

    <div class="logo">
        🛒 ตลาดออนไลน์วิทยาลัย
    </div>

    <div class="menu">

        <a href="index.php">
            🏠 หน้าหลัก
        </a>

        <?php if ($is_login) { ?>

            <a href="orders.php">
                📋 คำสั่งซื้อของฉัน
            </a>

            <?php if ($is_admin) { ?>

                <a href="admin.php">
                    👨‍💼 ผู้ดูแลระบบ
                </a>

            <?php } ?>

            <a href="logout.php">
                🚪 ออกจากระบบ
            </a>

        <?php } else { ?>

            <a href="login.php">
                🔐 เข้าสู่ระบบ
            </a>

            <a href="register.php">
                📝 สมัครสมาชิก
            </a>

        <?php } ?>

    </div>

</div>


<div class="container">

    <h1>🛍️ สินค้าทั้งหมด</h1>


    <!-- Search -->

    <div class="search-box">

        <form method="GET" class="search-form">

            <input
                type="text"
                name="search"
                placeholder="🔍 ค้นหาสินค้า..."
                value="<?php echo htmlspecialchars($search); ?>"
            >

            <select name="category_id">

                <option value="">
                    📂 ทุกหมวดหมู่
                </option>

                <?php while ($category = $category_result->fetch_assoc()) { ?>

                    <option
                        value="<?php echo $category["category_id"]; ?>"
                        <?php
                        if ($category_id == $category["category_id"]) {
                            echo "selected";
                        }
                        ?>
                    >
                        <?php echo htmlspecialchars($category["category_name"]); ?>
                    </option>

                <?php } ?>

            </select>

            <button type="submit" class="search-button">
                🔍 ค้นหา
            </button>

            <a href="index.php" class="reset-button">
                ↻ ล้าง
            </a>

        </form>

    </div>


    <!-- Products -->

    <?php if ($result->num_rows > 0) { ?>

        <div class="products">

            <?php while ($product = $result->fetch_assoc()) { ?>

                <div class="product-card">

                    <h3>
                        <?php echo htmlspecialchars($product["product_name"]); ?>
                    </h3>

                    <div class="category">
                        📂
                        <?php echo htmlspecialchars($product["category_name"]); ?>
                    </div>

                    <p>
                        <?php
                        echo htmlspecialchars(
                            $product["description"]
                        );
                        ?>
                    </p>

                    <div class="price">
                        💰
                        <?php
                        echo number_format(
                            $product["price"],
                            2
                        );
                        ?>
                        บาท
                    </div>

                    <div class="stock">

                        📦 เหลือ
                        <?php echo $product["quantity"]; ?>
                        ชิ้น

                    </div>

                    <?php if ($product["quantity"] > 0) { ?>

                        <?php if ($is_login) { ?>

                            <a
                                href="order.php?product_id=<?php echo $product["product_id"]; ?>"
                                class="order-button"
                            >
                                🛒 สั่งซื้อ
                            </a>

                        <?php } else { ?>

                            <a
                                href="login.php"
                                class="order-button"
                            >
                                🔐 เข้าสู่ระบบเพื่อสั่งซื้อ
                            </a>

                        <?php } ?>

                    <?php } else { ?>

                        <div class="out">
                            ❌ สินค้าหมด
                        </div>

                    <?php } ?>

                </div>

            <?php } ?>

        </div>

    <?php } else { ?>

        <div class="no-product">

            <h2>😢 ไม่พบสินค้า</h2>

            <p>
                ลองเปลี่ยนคำค้นหาหรือเลือกหมวดหมู่อื่น
            </p>

        </div>

    <?php } ?>

</div>

</body>

</html>