<?php
session_start();
include('../includes/db.php');

// Kiểm tra xem gia sư đã đăng nhập chưa
if (!isset($_SESSION['tutor_id'])) {
    header("Location: login.php");
    exit();
}

$tutor_id = $_SESSION['tutor_id'];

// Lấy danh sách tất cả các lớp học của gia sư
$query_classes = "SELECT * FROM classes WHERE tutor_id = ?";
$stmt_classes = $conn->prepare($query_classes);
$stmt_classes->bind_param("i", $tutor_id);
$stmt_classes->execute();
$result_classes = $stmt_classes->get_result();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Theo dõi các lớp đang dạy</title>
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

    <main>
        <h2>Danh sách các lớp đang dạy</h2>
        <table border="1">
            <tr>
                <th>Mã lớp</th>
                <th>Môn học</th>
                <th>Ngày học</th>
                <th>Trạng thái</th>
                <th>Hợp đồng</th>
                <th>Hành động</th>
                <th>Hủy lớp</th>
            </tr>
            <?php
            // Kiểm tra nếu có kết quả trả về
            if ($result_classes && $result_classes->num_rows > 0) {
                while ($row = $result_classes->fetch_assoc()) {
                    echo "<tr>
                            <td>" . htmlspecialchars($row['class_id']) . "</td>
                            <td>" . htmlspecialchars($row['subject']) . "</td>
                            <td>" . htmlspecialchars($row['class_date']?? 'Không có') . "</td>
                            <td>" . htmlspecialchars($row['status']) . "</td>
                            <td>";
                                // Kiểm tra nếu có file hợp đồng
                                if (!empty($row['contract_file'])) {
                                    echo "<a href='../uploads/" . htmlspecialchars($row['contract_file']) . "' target='_blank'>Xem hợp đồng</a>";
                                } else {
                                    echo "Chưa có hợp đồng";
                                }
                            echo "</td>
                            <td><a href='view_class_reports.php?class_id=" . $row['class_id'] . "'>Xem chi tiết</a></td>
                            <td><a href='../delete_class.php?class_id=" . $row['class_id'] . "' onclick=\"return confirm('Bạn có chắc chắn muốn xóa lớp học này?')\">Xóa lớp</a></td>
                        </tr>";
                }
            } else {
                echo "<tr><td colspan='6'>Không tìm thấy lớp học nào.</td></tr>";
            }
            ?>
        </table>

        <?php
        // Xử lý trường hợp có class_id trong URL
        if (isset($_GET['class_id']) && is_numeric($_GET['class_id'])) {
            $class_id = $_GET['class_id'];

            // Lấy thông tin lớp học từ bảng classes
            $query_class = "SELECT * FROM classes WHERE class_id = ? AND tutor_id = ?";
            $stmt_class = $conn->prepare($query_class);
            $stmt_class->bind_param("ii", $class_id, $tutor_id);
            $stmt_class->execute();
            $result_class = $stmt_class->get_result();

            if ($result_class->num_rows > 0) {
                $class = $result_class->fetch_assoc();

                echo "<h2>Chi tiết lớp học: " . htmlspecialchars($class['subject']) . "</h2>";

                // Lấy danh sách báo cáo từ bảng class_reports
                $query_reports = "SELECT * FROM class_reports WHERE class_id = ?";
                $stmt_reports = $conn->prepare($query_reports);
                $stmt_reports->bind_param("i", $class_id);
                $stmt_reports->execute();
                $result_reports = $stmt_reports->get_result();

                if ($result_reports->num_rows > 0) {
                    echo "<h3>Báo cáo lớp học</h3>";
                    echo "<table border='1'>
                            <tr>
                                <th>Ngày báo cáo</th>
                                <th>Tài liệu học</th>
                                <th>Phí</th>
                                <th>Trạng thái</th>
                                <th>Ngày học</th>
                                <th>Giờ học</th>
                                <th>Link học online</th>
                            </tr>";
                    while ($report = $result_reports->fetch_assoc()) {
                        echo "<tr>
                                <td>" . htmlspecialchars($report['report_date']?? 'Không có') . "</td>
                                <td>" . htmlspecialchars($report['materials']?? 'Không có') . "</td>
                                <td>" . htmlspecialchars($report['fee']?? 'Không có') . "</td>
                                <td>" . htmlspecialchars($report['class_status']) . "</td>
                                <td>" . htmlspecialchars($report['lesson_date']?? 'Không có') . "</td>
                                <td>" . htmlspecialchars($report['lesson_time']?? 'Không có') . "</td>
                                <td>" . htmlspecialchars($report['online_link']?? 'Không có') . "</td>
                            </tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<p>Chưa có báo cáo nào cho lớp học này.</p>";
                }

                // Form để gia sư cập nhật báo cáo lớp học
                ?>
                <form method="POST" action="">
                    <label for="materials">Tài liệu học:</label>
                    <textarea name="materials" rows="4" cols="50" required></textarea><br>

                    <label for="online_link">Link lớp học online:</label>
                    <input type="url" name="online_link"><br>

                    <label for="lesson_date">Ngày học:</label>
                    <input type="date" name="lesson_date" required><br>

                    <label for="lesson_time">Giờ học:</label>
                    <input type="time" name="lesson_time" required><br>

                    <button type="submit" name="update_report">Cập nhật báo cáo</button>
                </form>
                
                <?php
            } else {
                echo "<p>Lớp học không tồn tại hoặc bạn không có quyền truy cập.</p>";
            }
        }
        ?>

        <?php
        // Kiểm tra khi form báo cáo được gửi
        if (isset($_POST['update_report'])) {
            $materials = $_POST['materials'];
            $online_link = $_POST['online_link'];
            $cancellation_request = isset($_POST['cancellation_request']) ? 1 : 0;
            $lesson_date = $_POST['lesson_date'];
            $lesson_time = $_POST['lesson_time'];

            // Cập nhật báo cáo trong bảng class_reports
            $query_update_report = "UPDATE class_reports SET materials = ?, online_link = ?, lesson_date = ?, lesson_time = ? WHERE class_id = ?";
            $stmt_update_report = $conn->prepare($query_update_report);
            $stmt_update_report->bind_param("ssssi", $materials, $online_link, $lesson_date, $lesson_time, $class_id);
            $stmt_update_report->execute();

            if ($stmt_update_report->affected_rows > 0) {
                echo "<p>Báo cáo đã được cập nhật thành công.</p>";
            } else {
                echo "<p>Cập nhật báo cáo thất bại hoặc không có thay đổi.</p>";
            }
        }
        ?>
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
