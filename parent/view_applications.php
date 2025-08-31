<?php
session_start();
include('../includes/db.php');

// Kiểm tra xem phụ huynh đã đăng nhập chưa
if (!isset($_SESSION['parent_id'])) {
    header("Location: login.php");
    exit();
}

$parent_id = $_SESSION['parent_id'];

// Kiểm tra nếu có gia sư nào được duyệt
if (isset($_GET['approve_tutor_id']) && isset($_GET['job_id'])) {
    $tutor_id = $_GET['approve_tutor_id'];
    $job_id = $_GET['job_id'];

    // Lấy thông tin về lớp học từ bảng jobpostings
    $query_job = "SELECT subject, grade_level, day_of_week, start_time, end_time, hourly_rate, contract_file 
                  FROM jobpostings WHERE job_id = ?";
    $stmt_job = $conn->prepare($query_job);

    if ($stmt_job === false) {
        die('Error preparing query: ' . $conn->error);  // Hiển thị lỗi nếu truy vấn không thành công
    }

    $stmt_job->bind_param("i", $job_id);
    $stmt_job->execute();
    $result_job = $stmt_job->get_result();

    if ($result_job->num_rows > 0) {
        $job = $result_job->fetch_assoc();
        $subject = $job['subject'];
        $grade_level = $job['grade_level'];
        $day_of_week = $job['day_of_week'];
        $start_time = $job['start_time'];
        $end_time = $job['end_time'];
        $hourly_rate = $job['hourly_rate'];
        $contract_file = $job['contract_file'];

        // Cập nhật trạng thái lớp học là đã được nhận
        $query_update_job = "UPDATE jobpostings SET status = 'closed' WHERE job_id = ?";
        $stmt_update_job = $conn->prepare($query_update_job);

        if ($stmt_update_job === false) {
            die('Error preparing query: ' . $conn->error);  // Hiển thị lỗi nếu truy vấn không thành công
        }

        $stmt_update_job->bind_param("i", $job_id);
        $stmt_update_job->execute();

        // Cập nhật trạng thái gia sư là đã nhận lớp
        $query_update_application = "UPDATE applications SET status = 'accepted' WHERE job_id = ? AND tutor_id = ?";
        $stmt_update_application = $conn->prepare($query_update_application);

        if ($stmt_update_application === false) {
            die('Error preparing query: ' . $conn->error);  // Hiển thị lỗi nếu truy vấn không thành công
        }

        $stmt_update_application->bind_param("ii", $job_id, $tutor_id);
        $stmt_update_application->execute();

        // Xóa tất cả các ứng tuyển khác liên quan đến lớp học này
        $query_delete_other_applications = "DELETE FROM applications WHERE job_id = ? AND tutor_id != ?";
        $stmt_delete_other_applications = $conn->prepare($query_delete_other_applications);

        if ($stmt_delete_other_applications === false) {
            die('Error preparing query: ' . $conn->error);  // Hiển thị lỗi nếu truy vấn không thành công
        }

        $stmt_delete_other_applications->bind_param("ii", $job_id, $tutor_id);
        $stmt_delete_other_applications->execute();

        // Thêm lớp học vào bảng classes
        $query_add_class = "INSERT INTO classes (tutor_id, parent_id, subject, class_date, start_time, end_time, 
                            lesson_link, status, job_id, contract_file, delete_status, tutor_agreed, parent_agreed) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, 'active', ?, ?, 'waiting', 0, 0)";
        $stmt_add_class = $conn->prepare($query_add_class);

        if ($stmt_add_class === false) {
            die('Error preparing query: ' . $conn->error);  // Hiển thị lỗi nếu truy vấn không thành công
        }

        $class_date = date('Y-m-d');
        $lesson_link = '';

        $stmt_add_class->bind_param("iisssssis", $tutor_id, $parent_id, $subject, $class_date, $start_time, $end_time, 
                                    $lesson_link, $job_id, $contract_file);
        $stmt_add_class->execute();

        // Thêm báo cáo vào bảng class_reports
        $query_add_report = "INSERT INTO class_reports (class_id, report_date, class_status, fee) 
                            VALUES (LAST_INSERT_ID(), CURRENT_DATE(), 'pending', ?)";
        $stmt_add_report = $conn->prepare($query_add_report);

        if ($stmt_add_report === false) {
            die('Error preparing query: ' . $conn->error);  // Hiển thị lỗi nếu truy vấn không thành công
        }

        $stmt_add_report->bind_param("d", $hourly_rate);
        $stmt_add_report->execute();

        // Điều hướng lại trang sau khi duyệt
        header("Location: view_applications.php");
        exit();
    } else {
        die('Không tìm thấy lớp học hợp lệ.');
    }
}


// Lấy danh sách các lớp học mà phụ huynh đã đăng tuyển
$query_jobs = "
    SELECT job_id, subject, day_of_week, start_time, end_time, status 
    FROM jobpostings 
    WHERE parent_id = ?
";
$stmt_jobs = $conn->prepare($query_jobs);

if ($stmt_jobs === false) {
    die('Error preparing query: ' . $conn->error);  // Hiển thị lỗi nếu truy vấn không thành công
}

$stmt_jobs->bind_param("i", $parent_id);
$stmt_jobs->execute();
$result_jobs = $stmt_jobs->get_result();

// Lấy thông tin hồ sơ của phụ huynh
$query_profile = "SELECT * FROM parents WHERE parent_id = ?";
$stmt_profile = $conn->prepare($query_profile);

if ($stmt_profile === false) {
    die('Error preparing query: ' . $conn->error);  // Hiển thị lỗi nếu truy vấn không thành công
}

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
    <title>Danh Sách Gia Sư Ứng Tuyển</title>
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
        
        <h2>Chào mừng bạn đến với trang xem các gia sư ứng tuyển</h2>

        <h3>Các lớp học của bạn và các gia sư đã ứng tuyển:</h3>
        
        <?php while ($job = $result_jobs->fetch_assoc()): ?>
            <h4>Lớp học: <?php echo htmlspecialchars($job['subject']); ?> (<?php echo htmlspecialchars($job['day_of_week']) . ' ' . htmlspecialchars($job['start_time']) . ' - ' . htmlspecialchars($job['end_time']); ?>)</h4>
            <p><strong>Tình trạng lớp học:</strong> <?php echo htmlspecialchars($job['status']); ?></p>
            
            <?php if ($job['status'] == 'open'): ?>
                <a href="edit_job.php?job_id=<?php echo $job['job_id']; ?>">Chỉnh sửa lớp học</a>
            <?php endif; ?>

            <?php
            // Lấy danh sách gia sư đã ứng tuyển vào lớp này
            $query_applications = "
                SELECT tutors.name, tutors.email, tutors.phone_number, applications.status AS application_status, tutors.tutor_id, applications.contract_file
                FROM applications
                JOIN tutors ON applications.tutor_id = tutors.tutor_id
                WHERE applications.job_id = ?
            ";
            $stmt_apps = $conn->prepare($query_applications);
            
            if ($stmt_apps === false) {
                die('Error preparing query: ' . $conn->error);  // Hiển thị lỗi nếu truy vấn không thành công
            }
            
            $stmt_apps->bind_param("i", $job['job_id']);
            $stmt_apps->execute();
            $result_apps = $stmt_apps->get_result();
            
            if ($result_apps->num_rows > 0): ?>
                <table border="1">
                    <tr>
                        <th>Tên gia sư</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Trạng thái ứng tuyển</th>
                        <th>Hồ sơ gia sư</th>
                        <th>Hợp đồng gia sư</th>
                        <th>Duyệt gia sư</th>
                    </tr>
                    <?php while ($row = $result_apps->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
                            <td><?php echo htmlspecialchars($row['application_status']); ?></td>
                            <td><a href="tutor_profile.php?tutor_id=<?php echo $row['tutor_id']; ?>" class="btn">Xem hồ sơ</a></td>

                            <td>
                                <?php if (!empty($row['contract_file'])): ?>
                                    <a href="../uploads/<?php echo htmlspecialchars($row['contract_file']); ?>" target="_blank">Xem hợp đồng</a>
                                <?php else: ?>
                                    Không có hợp đồng
                                <?php endif; ?>
                            </td>
                            <td>
                                <!-- Thêm nút Duyệt gia sư -->
                                <?php if ($row['application_status'] == 'pending'): ?>
                                    <a href="view_applications.php?approve_tutor_id=<?php echo $row['tutor_id']; ?>&job_id=<?php echo $job['job_id']; ?>">Duyệt gia sư</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            <?php else: ?>
                <p>Chưa có gia sư ứng tuyển vào lớp học này.</p>
            <?php endif; ?>
            <hr>
        <?php endwhile; ?>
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
