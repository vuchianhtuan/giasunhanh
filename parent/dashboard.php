<?php
session_start();
include('../includes/db.php');

// Kiểm tra xem phụ huynh đã đăng nhập chưa
if (!isset($_SESSION['parent_id'])) {
    header("Location: login.php");
    exit();
}

$parent_id = $_SESSION['parent_id'];

// Lấy thông tin hồ sơ của phụ huynh
$query_profile = "SELECT * FROM parents WHERE parent_id = ?";
$stmt_profile = $conn->prepare($query_profile);
$stmt_profile->bind_param("i", $parent_id);
$stmt_profile->execute();
$result_profile = $stmt_profile->get_result();
$parent_profile = $result_profile->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Phụ Huynh</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <a href="dashboard.php" class="logo-link">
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
                <li><a href="update_profile.php">Cập nhật hồ sơ</a></li>
                <li><a href="search_tutors.php">Tìm gia sư</a></li>
                <li><a href="post_job.php">Tuyển gia sư</a></li>
                <li><a href="view_applications.php">Lớp đang tìm gia sư</a></li>
                <li><a href="view_class_reports.php">Lớp đang học</a></li>
                <li><a href="forum.php">Diễn đàn</a></li>
                <li><a href="logout.php">Đăng xuất</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container">
            <div class="left">
                <h2>Sinh viên tiêu biểu</h2>
                <img src="../Image/image1.jpg" alt="Image 1">
            </div>
            <div class="center">
                <h2>Về chúng tôi</h2>
                <img src="../Image/image2.jpg" alt="Image 2">
            </div>
            <div class="right">
                <h2>Sinh viên các trường</h2>
                <img src="../Image/image3.jpg" alt="Image 3">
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
            <a href="tel:0363964039">
                <img src="../Image/hotline.jpg" alt="Footer Image">
            </a>
        </div>
    </footer>
</body>
</html>
