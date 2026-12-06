<?php

session_start();
include "db.php";

// ตรวจสอบ Login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// ตรวจสอบ Admin
if ($_SESSION["role"] != "admin") {
    die("คุณไม่มีสิทธิ์เข้าหน้านี้");
}

// รับ product_id
$product_id = $_GET["product_id"] ?? 0;

// เมื่อกดบันทึก
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_name = $_POST["product_name"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $quantity = $_POST["quantity"];
    $category_id = $_POST["category_id"];

    $sql = "UPDATE products
            SET product_name = ?,
                description = ?,
                price = ?,
                quantity = ?,
                category_id = ?
            WHERE product_id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssdiii",
        $product_name,
        $description,
        $price,
        $quantity,
        $category_id,
        $product_id
    );

    if ($stmt->execute()) {
        header("Location: admin.php");
        exit();
    } else {
        echo "เกิดข้อผิดพลาด";
    }
}

// ดึงข้อมูลสินค้า
$sql = "SELECT * FROM products WHERE product_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();

$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("ไม่พบสินค้านี้");
}

// ดึงหมวดหมู่
$categories = $conn->query("SELECT * FROM categories");

?>

<!DOCTYPE html>
<html lang="th">

<head>

    <meta charset="UTF-8">

    <title>แก้ไขสินค้า</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 40px;
        }

        .box {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px #ccc;
        }

        h1 {
            text-align: center;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        textarea {
            height: 100px;
        }

        button {
            width: 100%;
            padding: 12px;
            cursor: pointer;
        }

    </style>

</head>

<body>

<div class="box">

    <h1>✏️ แก้ไขสินค้า</h1>

    <form method="POST">

        <label>ชื่อสินค้า</label>

        <input
            type="text"
            name="product_name"
            value="<?php echo htmlspecialchars($product["product_name"]); ?>"
            required
        >

        <label>รายละเอียด</label>

        <textarea name="description"><?php
            echo htmlspecialchars($product["description"]);
        ?></textarea>

        <label>ราคา</label>

        <input
            type="number"
            name="price"
            step="0.01"
            value="<?php echo $product["price"]; ?>"
            required
        >

        <label>จำนวนสินค้า</label>

        <input
            type="number"
            name="quantity"
            min="0"
            value="<?php echo $product["quantity"]; ?>"
            required
        >

        <label>หมวดหมู่</label>

        <select name="category_id" required>

            <?php while ($category = $categories->fetch_assoc()): ?>

                <option
                    value="<?php echo $category["category_id"]; ?>"
                    <?php
                    if ($category["category_id"] == $product["category_id"]) {
                        echo "selected";
                    }
                    ?>
                >

                    <?php echo $category["category_name"]; ?>

                </option>

            <?php endwhile; ?>

        </select>

        <button type="submit">
            💾 บันทึกการแก้ไข
        </button>

    </form>

    <br>

    <a href="admin.php">
        <button type="button">
            กลับหน้าผู้ดูแลระบบ
        </button>
    </a>

</div>

</body>

</html>