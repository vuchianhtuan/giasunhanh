<?php
session_start();
include('../includes/db.php');

// Kiểm tra xem phụ huynh đã đăng nhập chưa
if (!isset($_SESSION['parent_id'])) {
    header("Location: login.php");
    exit();
}

$parent_id = $_SESSION['parent_id'];

// Kiểm tra nếu có mã lớp học (job_id)
if (isset($_GET['job_id'])) {
    $job_id = $_GET['job_id'];

    // Lấy thông tin lớp học từ bảng jobpostings
    $query = "SELECT * FROM jobpostings WHERE job_id = ? AND parent_id = ? AND status = 'open'";
    $stmt = $conn->prepare($query);
    
    if ($stmt === false) {
        die('Error preparing query: ' . $conn->error);
    }
    
    $stmt->bind_param("ii", $job_id, $parent_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $job = $result->fetch_assoc();
    } else {
        die('Không tìm thấy lớp học hợp lệ.');
    }
} else {
    die('Không có mã lớp học.');
}

// Cập nhật thông tin lớp học khi form được submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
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
    // Xử lý file hợp đồng
    $contract_file = null;
    if (isset($_FILES['contract_file']) && $_FILES['contract_file']['error'] == 0) {
        $upload_dir = '../uploads/contracts/';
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

    // Cập nhật thông tin lớp học vào cơ sở dữ liệu
    $update_query = "UPDATE jobpostings 
                     SET subject = ?, grade_level = ?, day_of_week = ?, start_time = ?, end_time = ?, 
                         hourly_rate = ?, location = ?, description = ?, teaching_mode = ?, experience_required = ?, contract_profile = ?
                     WHERE job_id = ? AND parent_id = ?";
    $stmt_update = $conn->prepare($update_query);
    
    if ($stmt_update === false) {
        die('Error preparing query: ' . $conn->error);
    }
    
    $stmt_update->bind_param("sssssdsssssii", $subject, $grade_level, $day_of_week, $start_time, $end_time, 
                            $hourly_rate, $location, $description, $teaching_mode, $experience_required, $contract_profile, 
                            $job_id, $parent_id);
   
    $stmt_update->execute();
    
    // Điều hướng lại trang sau khi cập nhật
    header("Location: view_applications.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa lớp học</title>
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
                <h2>Chỉnh sửa thông tin lớp học: <?php echo htmlspecialchars($job['subject']); ?></h2>
                <form action="edit_job.php?job_id=<?php echo $job_id; ?>" method="POST" enctype="multipart/form-data">
                    <label for="subject">Môn học:</label>
                    <input type="text" name="subject" value="<?php echo htmlspecialchars($job['subject']); ?>" required><br>

                    <label for="grade_level">Trình độ học sinh:</label>
                    <input type="text" name="grade_level" value="<?php echo htmlspecialchars($job['grade_level']); ?>" required><br>

                    <label for="day_of_week">Thứ trong tuần:</label>
                    <select name="day_of_week" required>
                        <option value="Monday" <?php echo ($job['day_of_week'] == 'Monday') ? 'selected' : ''; ?>>Thứ 2</option>
                        <option value="Tuesday" <?php echo ($job['day_of_week'] == 'Tuesday') ? 'selected' : ''; ?>>Thứ 3</option>
                        <option value="Wednesday" <?php echo ($job['day_of_week'] == 'Wednesday') ? 'selected' : ''; ?>>Thứ 4</option>
                        <option value="Thursday" <?php echo ($job['day_of_week'] == 'Thursday') ? 'selected' : ''; ?>>Thứ 5</option>
                        <option value="Friday" <?php echo ($job['day_of_week'] == 'Friday') ? 'selected' : ''; ?>>Thứ 6</option>
                        <option value="Saturday" <?php echo ($job['day_of_week'] == 'Saturday') ? 'selected' : ''; ?>>Thứ 7</option>
                        <option value="Sunday" <?php echo ($job['day_of_week'] == 'Sunday') ? 'selected' : ''; ?>>Chủ nhật</option>
                    </select><br>

                    <label for="start_time">Giờ bắt đầu:</label>
                    <input type="time" name="start_time" value="<?php echo htmlspecialchars($job['start_time']); ?>" required><br>

                    <label for="end_time">Giờ kết thúc:</label>
                    <input type="time" name="end_time" value="<?php echo htmlspecialchars($job['end_time']); ?>" required><br>

                    <label for="hourly_rate">Giá mỗi giờ (VND):</label>
                    <input type="number" step="0.01" name="hourly_rate" value="<?php echo htmlspecialchars($job['hourly_rate']); ?>" required><br>

                    <label for="location">Địa điểm:</label>
                    <input type="text" name="location" value="<?php echo htmlspecialchars($job['location']); ?>" required><br>

                    <label for="teaching_mode">Hình thức dạy học:</label>
                    <select name="teaching_mode" required>
                        <option value="online" <?php echo ($job['teaching_mode'] == 'online') ? 'selected' : ''; ?>>Online</option>
                        <option value="offline" <?php echo ($job['teaching_mode'] == 'offline') ? 'selected' : ''; ?>>Offline</option>
                    </select><br>

                    <label for="experience_required">Kinh nghiệm yêu cầu (năm):</label>
                    <input type="number" name="experience_required" value="<?php echo htmlspecialchars($job['experience_required']); ?>" min="0" required><br>

                    <label for="contract_file">Hợp đồng hiện tại:</label>
                    <?php if (!empty($job['contract_file'])): ?>
                        <p>
                            <a href="<?php echo htmlspecialchars($job['contract_file']); ?>" target="_blank">Xem hợp đồng đã tải lên</a>
                        </p>
                    <?php else: ?>
                        <p>Chưa có hợp đồng nào được tải lên trước đó.</p>
                    <?php endif; ?>
                    
                    <label for="contract_file">Tải lên hợp đồng mới (nếu cần):</label>
                    <input type="file" name="contract_file" accept=".pdf,.doc,.docx"><br>

                    <label for="description">Mô tả chi tiết:</label>
                    <textarea name="description" required><?php echo htmlspecialchars($job['description']); ?></textarea><br>

                    <button type="submit">Cập nhật thông tin lớp học</button>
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
