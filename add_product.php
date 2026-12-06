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

$message = "";

// เมื่อกดเพิ่มสินค้า
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_name = $_POST["product_name"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $quantity = $_POST["quantity"];
    $category_id = $_POST["category_id"];

    $user_id = $_SESSION["user_id"];

    $sql = "INSERT INTO products
            (user_id, category_id, product_name, description, price, quantity)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "iissdi",
        $user_id,
        $category_id,
        $product_name,
        $description,
        $price,
        $quantity
    );

    if ($stmt->execute()) {
        $message = "เพิ่มสินค้าสำเร็จ!";
    } else {
        $message = "เกิดข้อผิดพลาด";
    }
}

// ดึงหมวดหมู่
$categories = $conn->query("SELECT * FROM categories");

?>

<!DOCTYPE html>
<html lang="th">

<head>

    <meta charset="UTF-8">

    <title>เพิ่มสินค้า</title>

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

        .message {
            text-align: center;
            margin-bottom: 15px;
            color: green;
        }

    </style>

</head>

<body>

<div class="box">

    <h1>➕ เพิ่มสินค้า</h1>

    <?php if ($message != ""): ?>

        <div class="message">
            <?php echo $message; ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <label>ชื่อสินค้า</label>

        <input
            type="text"
            name="product_name"
            required
        >

        <label>รายละเอียด</label>

        <textarea
            name="description"
        ></textarea>

        <label>ราคา</label>

        <input
            type="number"
            name="price"
            step="0.01"
            required
        >

        <label>จำนวนสินค้า</label>

        <input
            type="number"
            name="quantity"
            min="0"
            required
        >

        <label>หมวดหมู่</label>

        <select name="category_id" required>

            <option value="">-- เลือกหมวดหมู่ --</option>

            <?php while ($category = $categories->fetch_assoc()): ?>

                <option value="<?php echo $category["category_id"]; ?>">

                    <?php echo $category["category_name"]; ?>

                </option>

            <?php endwhile; ?>

        </select>

        <button type="submit">
            ➕ เพิ่มสินค้า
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