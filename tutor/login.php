<?php
session_start();

include('../includes/db.php');

if (isset($_SESSION['tutor_id'])) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM tutors WHERE email = ? AND password = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $tutor = $result->fetch_assoc();
        $_SESSION['tutor_id'] = $tutor['tutor_id'];
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Thông tin đăng nhập không chính xác.";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Gia Sư</title>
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
                <h2>Xin chào Gia Sư!</h2>
            </div>
        </div>

        <div class="login-container">
            <div class="login-form">
                <form method="POST" action="">
                    <h2>Đăng nhập Gia Sư</h2>
                    <div class="input-group">
                        <label for="email">Email:</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="input-group">
                        <label for="password">Mật khẩu:</label>
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit">Đăng nhập</button>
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
