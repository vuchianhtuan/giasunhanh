<?php
session_start();
include('../includes/db.php');

// Kiểm tra xem phụ huynh đã đăng nhập chưa
if (!isset($_SESSION['parent_id'])) {
    die('Phụ huynh chưa đăng nhập.');
}

$parent_id = $_SESSION['parent_id'];

// Kiểm tra xem có 'class_id' trong URL không để lấy thông tin chi tiết lớp học
if (isset($_GET['class_id']) && is_numeric($_GET['class_id'])) {
    $class_id = $_GET['class_id'];

    // Lấy thông tin chi tiết lớp học từ bảng classes và bảng class_reports
    $query_class_details = "
        SELECT c.class_id, c.subject, c.class_date, c.start_time, c.end_time, c.lesson_link, 
               c.status AS class_status, c.contract_file, 
               r.report_date, r.materials AS class_materials, r.fee, r.confirmation_from_parent, 
               r.class_status AS report_status, r.lesson_date, r.lesson_time, 
               r.online_link AS report_online_link
        FROM classes c
        LEFT JOIN class_reports r ON c.class_id = r.class_id
        WHERE c.class_id = ? AND c.parent_id = ?
    ";
    $stmt_class_details = $conn->prepare($query_class_details);

    if ($stmt_class_details === false) {
        die('Lỗi trong câu lệnh SQL: ' . $conn->error);
    }

    $stmt_class_details->bind_param("ii", $class_id, $parent_id);
    $stmt_class_details->execute();

    // Kiểm tra lỗi sau khi thực thi câu truy vấn
    if ($stmt_class_details->error) {
        die('Lỗi khi thực thi câu lệnh SQL: ' . $stmt_class_details->error);
    }

    $result_class_details = $stmt_class_details->get_result();

    // Kiểm tra xem có kết quả trả về không
    if ($result_class_details->num_rows > 0) {
        $class_details = $result_class_details->fetch_assoc();
    } else {
        die('Không tìm thấy lớp học chi tiết.');
    }
} else {
    // Nếu không có 'class_id' thì hiển thị danh sách lớp học
    $query_classes = "
        SELECT c.class_id, c.subject, c.class_date, c.status, c.contract_file, c.tutor_id
        FROM classes c
        WHERE c.parent_id = ? 
    ";
    $stmt_classes = $conn->prepare($query_classes);

    // Kiểm tra nếu câu lệnh SQL có thể thực thi được
    if ($stmt_classes === false) {
        die('Lỗi trong câu lệnh SQL: ' . $conn->error);
    }

    $stmt_classes->bind_param("i", $parent_id);
    $stmt_classes->execute();

    // Kiểm tra lỗi sau khi thực thi câu truy vấn
    if ($stmt_classes->error) {
        die('Lỗi khi thực thi câu lệnh SQL: ' . $stmt_classes->error);
    }

    $result_classes = $stmt_classes->get_result();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách các lớp con đang học</title>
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
        <h2>Danh sách các lớp con của bạn đang học</h2>
        <?php if (isset($class_details)): ?>
            <h3>Chi tiết lớp học</h3>
            <table>
                <tr>
                    <th>Mã lớp</th>
                    <td><?php echo htmlspecialchars($class_details['class_id']); ?></td>
                </tr>
                <tr>
                    <th>Môn học</th>
                    <td><?php echo htmlspecialchars($class_details['subject']); ?></td>
                </tr>
                <tr>
                    <th>Ngày học</th>
                    <td><?php echo htmlspecialchars($class_details['class_date']?? 'Không có'); ?></td>
                </tr>
                <tr>
                    <th>Giờ bắt đầu</th>
                    <td><?php echo htmlspecialchars($class_details['start_time']?? 'Không có'); ?></td>
                </tr>
                <tr>
                    <th>Giờ kết thúc</th>
                    <td><?php echo htmlspecialchars($class_details['end_time']?? 'Không có'); ?></td>
                </tr>
                <tr>
                    <th>Trạng thái lớp học</th>
                    <td><?php echo htmlspecialchars($class_details['class_status']); ?></td>
                </tr>
                <tr>
                    <th>Liên kết học online</th>
                    <td><a href="<?php echo htmlspecialchars($class_details['lesson_link']); ?>" target="_blank">Xem lớp học</a></td>
                </tr>
            </table>

            <h3>Báo cáo lớp học</h3>
            <table>
                <tr>
                    <th>Ngày báo cáo</th>
                    <td><?php echo htmlspecialchars($class_details['report_date']); ?></td>
                </tr>
                <tr>
                    <th>Tài liệu lớp học</th>
                    <td><?php echo htmlspecialchars($class_details['class_materials']?? 'Không có'); ?></td>
                </tr>
                <tr>
                    <th>Học phí</th>
                    <td><?php echo htmlspecialchars($class_details['fee']?? 'Không có'); ?> VNĐ</td>
                </tr>
                <tr>
                    <th>Xác nhận từ phụ huynh</th>
                    <td><?php echo htmlspecialchars($class_details['confirmation_from_parent']); ?></td>
                </tr>
                <tr>
                    <th>Trạng thái lớp học (báo cáo)</th>
                    <td><?php echo htmlspecialchars($class_details['report_status']); ?></td>
                </tr>
                <tr>
                    <th>Ngày học (báo cáo)</th>
                    <td><?php echo htmlspecialchars($class_details['lesson_date']?? 'Không có'); ?></td>
                </tr>
                <tr>
                    <th>Giờ học (báo cáo)</th>
                    <td><?php echo htmlspecialchars($class_details['lesson_time']?? 'Không có'); ?></td>
                </tr>
                <tr>
                    <th>Liên kết học online (báo cáo)</th>
                    <td><a href="<?php echo htmlspecialchars($class_details['report_online_link']); ?>" target="_blank">Xem lớp học</a></td>
                </tr>
            </table>

            <a href="view_class_reports.php" class="back-button">Quay lại danh sách các lớp</a>


        <?php else: ?>
            <!-- Hiển thị danh sách lớp học nếu không có class_id -->
            <table>
                <thead>
                    <tr>
                        <th>Mã lớp</th>
                        <th>Môn học</th>
                        <th>Ngày học</th>
                        <th>Trạng thái</th>
                        <th>Hồ sơ gia sư</th>
                        <th>Hợp đồng</th>
                        <th>Hành động</th>
                        <th>Hủy lớp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Kiểm tra nếu có kết quả trả về
                    if ($result_classes && $result_classes->num_rows > 0) {
                        while ($row = $result_classes->fetch_assoc()) {
                            // Hiển thị thông tin lớp học
                            echo "<tr>
                                    <td>" . htmlspecialchars($row['class_id']) . "</td>
                                    <td>" . htmlspecialchars($row['subject']) . "</td>
                                    <td>" . htmlspecialchars($row['class_date']?? 'Không có') . "</td>
                                    <td>" . htmlspecialchars($row['status']) . "</td>
                                    <td><a href='tutor_profile.php?tutor_id=" . $row['tutor_id'] . "'>Xem hồ sơ gia sư</a></td>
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
                </tbody>
            </table>
        <?php endif; ?>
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
