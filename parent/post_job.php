<?php
session_start();
include('../includes/db.php');

// Kiểm tra xem người dùng đã đăng nhập chưa
if (!isset($_SESSION['parent_id'])) {
    die("Bạn cần đăng nhập trước khi đăng lớp học.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $parent_id = $_SESSION['parent_id'];
    $subject = $_POST['subject'];
    $grade_level = $_POST['grade_level'];
    $day_of_week = $_POST['day_of_week'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $hourly_rate = $_POST['hourly_rate'];
    $location = $_POST['location'];
    $description = $_POST['description'];
    $teaching_mode = $_POST['teaching_mode'];
    $experience_required = $_POST['experience_required'];
    $contract_file = null;
    if (isset($_FILES['contract_file']) && $_FILES['contract_file']['error'] == 0) {
        $upload_dir = '../uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $contract_file = $upload_dir . basename($_FILES['contract_file']['name']);
        if (!move_uploaded_file($_FILES['contract_file']['tmp_name'], $contract_file)) {
            die("Lỗi khi tải file hợp đồng lên.");
        }
    } else {
        die("Bạn cần tải lên file hợp đồng đã ký.");
    }

    $query = "INSERT INTO jobpostings (parent_id, subject, grade_level, day_of_week, start_time, end_time, hourly_rate, location, description, teaching_mode, experience_required, contract_file, status, created_at) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'open', NOW())";

    $stmt = $conn->prepare($query);

    if (!$stmt) {
        die("Lỗi chuẩn bị câu lệnh SQL: " . $conn->error);
    }

    $stmt->bind_param("isssssdsssis", $parent_id, $subject, $grade_level, $day_of_week, $start_time, $end_time, $hourly_rate, $location, $description, $teaching_mode, $experience_required, $contract_file);

    if ($stmt->execute()) {
        echo "Lớp học đã được đăng thành công.";
    } else {
        echo "Lỗi khi đăng lớp học: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Tuyển Gia Sư</title>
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
            <div class="form-wrapper">
                <h2>Đăng lớp tuyển gia sư</h2>
                <form method="POST" action="" enctype="multipart/form-data">
                    <label for="subject">Môn học:</label>
                    <input type="text" name="subject" required><br>

                    <label for="grade_level">Trình độ học sinh:</label>
                    <input type="text" name="grade_level" required><br>

                    <label for="day_of_week">Thứ trong tuần:</label>
                    <select name="day_of_week" required>
                        <option value="Monday">Thứ 2</option>
                        <option value="Tuesday">Thứ 3</option>
                        <option value="Wednesday">Thứ 4</option>
                        <option value="Thursday">Thứ 5</option>
                        <option value="Friday">Thứ 6</option>
                        <option value="Saturday">Thứ 7</option>
                        <option value="Sunday">Chủ nhật</option>
                    </select><br>

                    <label for="start_time">Giờ bắt đầu:</label>
                    <input type="time" name="start_time" required><br>

                    <label for="end_time">Giờ kết thúc:</label>
                    <input type="time" name="end_time" required><br>

                    <label for="hourly_rate">Giá mỗi giờ (VND):</label>
                    <input type="number" step="0.01" name="hourly_rate" required><br>

                    <label for="location">Địa điểm:</label>
                    <input type="text" name="location" required><br>

                    <label for="teaching_mode">Hình thức dạy học:</label>
                    <select name="teaching_mode" required>
                        <option value="online">Online</option>
                        <option value="offline">Offline</option>
                    </select><br>

                    <label for="experience_required">Kinh nghiệm yêu cầu (năm):</label>
                    <input type="number" name="experience_required" min="0" required><br>
                        
                    <label for="contract_file">File hợp đồng có chữ ký:</label>
                    <input type="file" name="contract_file" accept=".pdf,.doc,.docx" required><br>

                    <p>
                        <a href="../Image/contract_template.docx" download>Nhấn vào đây để tải mẫu hợp đồng</a>
                    </p>

                    <label for="description">Mô tả chi tiết:</label>
                    <textarea name="description" required></textarea><br>

                    <button type="submit">Đăng tuyển</button>
                </form>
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
