<?php
include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    // ตรวจสอบอีเมลซ้ำ
    $check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {

        $message = "อีเมลนี้มีผู้ใช้งานแล้ว";

    } else {

        // เข้ารหัสรหัสผ่าน
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password, role)
                VALUES (?, ?, ?, 'student')";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $email, $password_hash);

        if ($stmt->execute()) {
            $message = "สมัครสมาชิกสำเร็จ!";
        } else {
            $message = "เกิดข้อผิดพลาด";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>สมัครสมาชิก</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 50px;
        }

        .register-box {
            background: white;
            width: 350px;
            margin: auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px #ccc;
        }

        h1 {
            text-align: center;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            cursor: pointer;
        }

        .message {
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="register-box">

    <h1>📝 สมัครสมาชิก</h1>

    <?php if ($message != ""): ?>
        <div class="message">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>ชื่อ</label>
        <input type="text" name="name" required>

        <label>อีเมล</label>
        <input type="email" name="email" required>

        <label>รหัสผ่าน</label>
        <input type="password" name="password" required>

        <button type="submit">
            สมัครสมาชิก
        </button>

    </form>

    <p style="text-align:center;">
        มีบัญชีแล้ว?
        <a href="login.php">เข้าสู่ระบบ</a>
    </p>

</div>

</body>
</html>