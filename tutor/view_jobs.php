<?php
session_start();
include('../includes/db.php');

// Kiểm tra nếu người dùng đã đăng nhập
if (!isset($_SESSION['tutor_id'])) {
    header("Location: login.php");
    exit();
}

$message = ""; // Biến để lưu thông báo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['job_id'])) {
    $tutor_id = $_SESSION['tutor_id'];
    $job_id = intval($_POST['job_id']);

    // Kiểm tra nếu có file hợp đồng tải lên
    if (isset($_FILES['contract_file']) && $_FILES['contract_file']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['contract_file']['tmp_name'];
        $file_name = time() . "_" . basename($_FILES['contract_file']['name']); // Đảm bảo tên file không bị trùng
        $upload_dir = "../uploads/";
        $file_path = $upload_dir . $file_name;

        if (move_uploaded_file($file_tmp, $file_path)) {
            // Kiểm tra xem gia sư đã ứng tuyển vào lớp này chưa
            $query = "SELECT * FROM applications WHERE tutor_id = ? AND job_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ii", $tutor_id, $job_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $message = "Bạn đã ứng tuyển vào lớp học này.";
            } else {
                // Thêm ứng tuyển mới
                $query = "INSERT INTO applications (job_id, tutor_id, status, contract_file) VALUES (?, ?, 'pending', ?)";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("iis", $job_id, $tutor_id, $file_name);

                if ($stmt->execute()) {
                    $message = "Ứng tuyển thành công!";
                } else {
                    $message = "Có lỗi xảy ra. Vui lòng thử lại.";
                }
            }
        } else {
            $message = "Không thể tải file lên. Vui lòng thử lại.";
        }
    } else {
        $message = "Vui lòng tải lên file hợp đồng.";
    }
}
// Khai báo biến tìm kiếm
$location = isset($_GET['location']) ? trim($_GET['location']) : '';
$subject = isset($_GET['subject']) ? trim($_GET['subject']) : '';
$grade_level = isset($_GET['grade_level']) ? trim($_GET['grade_level']) : '';
$hourly_rate = isset($_GET['hourly_rate']) ? floatval($_GET['hourly_rate']) : 0;
$experience_required = isset($_GET['experience_required']) ? intval($_GET['experience_required']) : 0;
$teaching_mode = isset($_GET['teaching_mode']) ? trim($_GET['teaching_mode']) : '';

$query = "SELECT * FROM jobpostings WHERE status = 'open'";
$params = [];
$types = "";

// Thêm các điều kiện tìm kiếm vào truy vấn
if (!empty($location)) {
    $query .= " AND location LIKE ?";
    $params[] = "%$location%";
    $types .= "s";
}

if (!empty($subject)) {
    $query .= " AND subject LIKE ?";
    $params[] = "%$subject%";
    $types .= "s";
}

if (!empty($grade_level)) {
    $query .= " AND grade_level LIKE ?";
    $params[] = "%$grade_level%";
    $types .= "s";
}

if ($hourly_rate > 0) {
    $query .= " AND hourly_rate <= ?";
    $params[] = $hourly_rate;
    $types .= "d";
}

if ($experience_required > 0) {
    $query .= " AND experience_required <= ?";
    $params[] = $experience_required;
    $types .= "i";
}

if (!empty($teaching_mode)) {
    $query .= " AND teaching_mode = ?";
    $params[] = $teaching_mode;
    $types .= "s";
}

// Chuẩn bị và thực thi truy vấn
$stmt = $conn->prepare($query);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xem Các Lớp Học</title>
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
                <li><a href="view_jobs.php">Lớp đang tuyển gia sư</a></li>
                <li><a href="view_class_reports.php">Lớp đang dạy</a></li>
                <li><a href="forum.php">Diễn đàn</a></li>
                <li><a href="logout.php">Đăng xuất</a></li>
            </ul>
        </nav>
    </header>

    <!-- Form tìm kiếm -->
    <form method="get" action="view_jobs.php">
        <label for="location">Địa điểm:</label>
        <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($location); ?>">
        
        <label for="subject">Môn học:</label>
        <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($subject); ?>">
        
        <label for="grade_level">Cấp học:</label>
        <input type="text" id="grade_level" name="grade_level" value="<?php echo htmlspecialchars($grade_level); ?>">
        
        <label for="hourly_rate">Học phí (VND):</label>
        <input type="number" id="hourly_rate" name="hourly_rate" value="<?php echo $hourly_rate; ?>">
        
        <label for="experience_required">Kinh nghiệm yêu cầu (năm):</label>
        <input type="number" id="experience_required" name="experience_required" value="<?php echo $experience_required; ?>">
        
        <label for="teaching_mode">Hình thức dạy học:</label>
        <select id="teaching_mode" name="teaching_mode">
            <option value="online" <?php echo ($teaching_mode == 'online' ? 'selected' : ''); ?>>Online</option>
            <option value="offline" <?php echo ($teaching_mode == 'offline' ? 'selected' : ''); ?>>Offline</option>
        </select>

        <button type="submit">Tìm kiếm</button>
    </form>

    <main>
        <h2>Các lớp học hiện có:</h2>
        <table>
            <thead>
                <tr>
                    <th>Môn học</th>
                    <th>Cấp học</th>
                    <th>Địa điểm</th>
                    <th>Học phí</th>
                    <th>Kinh nghiệm yêu cầu</th>
                    <th>Hình thức</th>
                    <th>Ngày học</th>
                    <th>Giờ học</th>
                    <th>Tình trạng</th>
                    <th>Hợp đồng</th>
                    <th>Ứng tuyển</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                // Lặp qua kết quả và hiển thị thông tin lớp học
                while ($row = $result->fetch_assoc()): 
                    $date = isset($row['day_of_week']) ? $row['day_of_week'] : 'Không có';
                    $start_time = isset($row['start_time']) ? date("H:i", strtotime($row['start_time'])) : 'Không có';
                    $end_time = isset($row['end_time']) ? date("H:i", strtotime($row['end_time'])) : 'Không có';
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['subject']); ?></td>
                        <td><?php echo htmlspecialchars($row['grade_level']); ?></td>
                        <td><?php echo htmlspecialchars($row['location']); ?></td>
                        <td><?php echo number_format($row['hourly_rate'], 2); ?> VND</td>
                        <td><?php echo $row['experience_required']; ?> năm</td>
                        <td><?php echo $row['teaching_mode']; ?></td>
                        <td><?php echo $date; ?></td>
                        <td><?php echo $start_time . " - " . $end_time; ?></td>
                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                        <td>
                            <?php if (!empty($row['contract_file'])): ?>
                                <a href="../uploads/<?php echo htmlspecialchars($row['contract_file']); ?>" download>Tải hợp đồng</a>
                            <?php else: ?>
                                Không có
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="post" enctype="multipart/form-data" action="view_jobs.php">
                                <input type="hidden" name="job_id" value="<?php echo $row['job_id']; ?>">
                                <label for="contract_file">File hợp đồng:</label>
                        		<input type="file" name="contract_file" required>
                                <button type="submit">Ứng tuyển</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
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
