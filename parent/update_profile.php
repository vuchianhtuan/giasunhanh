<?php
session_start();
include('../includes/db.php');

$parent_id = $_SESSION['parent_id'];

// Nếu phương thức yêu cầu là POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy các giá trị từ form
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];
    $child_name = $_POST['child_name'];
    $child_age = $_POST['child_age'];
    $learning_goals = $_POST['learning_goals'];

    $preferred_schedule = $_POST['preferred_schedule'];

    // Kiểm tra nếu preferred_schedule không trống
    if (empty($preferred_schedule)) {
        echo "Lịch học ưu tiên không được để trống!";
        exit();
    }

    $budget = $_POST['budget'];
    if (!is_numeric($budget)) {
        echo "Ngân sách không hợp lệ!";
        exit();
    }

    // Kiểm tra và xử lý trạng thái
    $status = $_POST['status'];

    // Cập nhật thông tin phụ huynh vào cơ sở dữ liệu
    $query = "UPDATE parents SET name = ?, email = ?, phone_number = ?, address = ?, child_name = ?, child_age = ?, learning_goals = ?, preferred_schedule = ?, budget = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE parent_id = ?";
    $stmt = $conn->prepare($query);

    // Kiểm tra việc chuẩn bị câu lệnh
    if (!$stmt) {
        die("Lỗi chuẩn bị câu lệnh: " . $conn->error);
    }

    // Bind dữ liệu và thực thi câu lệnh
    $stmt->bind_param("ssssssissdi", $name, $email, $phone_number, $address, $child_name, $child_age, $learning_goals, $preferred_schedule, $budget, $status, $parent_id);
    
    // Kiểm tra lỗi khi thực thi câu lệnh
    if ($stmt->execute()) {
        echo "Thông tin đã được cập nhật thành công.";
    } else {
        echo "Lỗi khi cập nhật thông tin: " . $stmt->error;
    }
}

// Lấy thông tin hiện tại của phụ huynh
$query = "SELECT * FROM parents WHERE parent_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $parent_id);
$stmt->execute();
$parent = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập Nhật Thông Tin Phụ Huynh</title>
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
                <h2>Cập nhật thông tin phụ huynh</h2>
                <form method="POST" action="">
                    <label for="name">Tên:</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($parent['name'] ?? 'Không có'); ?>" required><br>

                    <label for="email">Email:</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($parent['email']?? 'Không có'); ?>" required><br>

                    <label for="phone_number">Số điện thoại:</label>
                    <input type="text" name="phone_number" value="<?php echo htmlspecialchars($parent['phone_number']?? 'Không có'); ?>" required><br>

                    <label for="address">Địa chỉ:</label>
                    <input type="text" name="address" value="<?php echo htmlspecialchars($parent['address']?? 'Không có'); ?>" required><br>

                    <label for="child_name">Tên con:</label>
                    <input type="text" name="child_name" value="<?php echo htmlspecialchars($parent['child_name']?? 'Không có'); ?>" required><br>

                    <label for="child_age">Tuổi con:</label>
                    <input type="number" name="child_age" value="<?php echo htmlspecialchars($parent['child_age']?? 'Không có'); ?>" required><br>

                    <label for="learning_goals">Mục tiêu học tập:</label>
                    <textarea name="learning_goals" required><?php echo htmlspecialchars($parent['learning_goals']?? 'Không có'); ?></textarea><br>

                    <!-- Lịch học ưu tiên -->
                    <label for="preferred_schedule">Lịch học ưu tiên:</label>
                    <textarea name="preferred_schedule" required><?php echo htmlspecialchars($parent['preferred_schedule']?? 'Không có'); ?></textarea><br>

                    <label for="budget">Ngân sách:</label>
                    <input type="number" step="0.01" name="budget" value="<?php echo htmlspecialchars($parent['budget']?? 'Không có'); ?>" required><br>

                    <label for="status">Trạng thái:</label>
                    <select name="status" required>
                        <option value="active" <?php echo $parent['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo $parent['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select><br>

                    <button type="submit">Cập nhật</button>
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
