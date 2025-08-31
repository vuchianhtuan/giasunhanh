<?php
session_start();
include('../includes/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];
    $child_name = $_POST['child_name'];
    $child_age = $_POST['child_age'];
    $learning_goals = $_POST['learning_goals'];

    $query = "INSERT INTO parents (name, email, password, phone_number, address, child_name, child_age, learning_goals) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssssis", $name, $email, $password, $phone_number, $address, $child_name, $child_age, $learning_goals);
    $stmt->execute();

    echo "Đăng ký thành công! Bạn có thể đăng nhập ngay.";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký Phụ Huynh</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <a href="../index.php" class="logo-link">
            <div class="logo">
                <img src="../Image/logo.jpg" alt="Logo">
                <h1>
                    <span>GIA</span>
                    <span>SƯ</span>
                    <span>NHANH</span>
                </h1>
            </div>
        </a>
    </header>
    <main>
        <div class="container">
            <div class="left">
                <h2>Xin chào Phụ huynh!</h2>
            </div>
        </div>

        <div class="login-container">
            <div class="login-form">
                <form method="POST" action="">
                <h2>Đăng ký Phụ huynh</h2>
                <div class="input-group">
                    <label for="name">Tên:</label>
                    <input type="text" name="name" required><br>
                    <label for="email">Email:</label>
                    <input type="email" name="email" required><br>
                    <label for="password">Mật khẩu:</label>
                    <input type="password" name="password" required><br>
                    <label for="phone_number">Số điện thoại:</label>
                    <input type="text" name="phone_number" required><br>
                    <label for="address">Địa chỉ:</label>
                    <input type="text" name="address" required><br>
                    <label for="child_name">Tên con:</label>
                    <input type="text" name="child_name" required><br>
                    <label for="child_age">Tuổi con:</label>
                    <input type="number" name="child_age" required><br>
                    <label for="learning_goals">Mục tiêu học tập:</label>
                    <input type="text" name="learning_goals" required><br>
                    </div>
                    <button type="submit">Đăng ký</button>
                </form>
            </div>
        </div>
    </main>
    <footer>
        <div class="organizer-info">
            <h2>GIASUNHANH</h2>
            <p>Hotline: 0363 964 039</p>
            <p>Email: <a href="mailto:tuanvuchianh@gmail.com">giasunhanh@gmail.com</a></p>
            <p>Địa chỉ: Đơn nguyên 1, ký túc xá Mỹ Đình, Nam Từ Liêm, Hà Nội</p>
            <p>Website giúp kết nối gia sư và phụ huynh.</p>
        </div>
        <div class="footer-image">
            <a href="https://zalo.me/0818018884" target="_blank">
                <img src="../Image/zalo.jpg" alt="Footer Image">
            </a>
            <a href="tel:0363964039">
                <img src="../Image/hotline.jpg" alt="Footer Image">
            </a>
        </div>
    </footer>
</body>
</html>
