<?php include('includes/db.php'); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutoring Website</title>
    <link rel="stylesheet" href="style.css">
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
        <nav>
            <ul>
                <li><a href="tutor/register.php">Đăng ký Gia sư</a></li>
                <li><a href="parent/register.php">Đăng ký Phụ huynh</a></li>
                <li><a href="tutor/login.php">Đăng nhập Gia sư</a></li>
                <li><a href="parent/login.php">Đăng nhập Phụ huynh</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container">
            <div class="left">
                <h2>Sinh viên tiêu biểu</h2>
                <img src="Image/image1.jpg" alt="Image 1">
            </div>
            <div class="center">
                <h2>Về chúng tôi</h2>
                <img src="Image/image2.jpg" alt="Image 2">
            </div>
            <div class="right">
                <h2>Sinh viên các trường</h2>
                <img src="Image/image3.jpg" alt="Image 3">
            </div>
        </div>
    </main>

    <footer id="contact">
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
            <!-- Link to Hotline -->
            <a href="tel:0363964039">
                <img src="../Image/hotline.jpg" alt="Footer Image">
            </a>
        </div>
    </footer>
</body>
</html>
