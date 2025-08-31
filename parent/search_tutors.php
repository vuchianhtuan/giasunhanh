<?php
session_start();
include('../includes/db.php');

// Kiểm tra xem phụ huynh đã đăng nhập chưa
if (!isset($_SESSION['parent_id'])) {
    header("Location: login.php");
    exit();
}

// Thiết lập số gia sư hiển thị trên mỗi trang
$per_page = 6;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $per_page;

// Lấy các tiêu chí tìm kiếm từ form
$location = isset($_GET['location']) ? $_GET['location'] : '';
$subject = isset($_GET['subject']) ? $_GET['subject'] : '';
$level = isset($_GET['level']) ? $_GET['level'] : '';
$teaching_mode = isset($_GET['teaching_mode']) ? $_GET['teaching_mode'] : '';
$experience = isset($_GET['experience']) ? intval($_GET['experience']) : 0;
$hourly_rate = isset($_GET['hourly_rate']) ? intval($_GET['hourly_rate']) : 0;

// Lọc gia sư theo các tiêu chí tìm kiếm
$query = "
    SELECT t.* 
    FROM tutors t
    WHERE t.status = 'active'";

if ($location) {
    $query .= " AND t.address LIKE ?";  // Lọc theo địa chỉ
}
if ($subject) {
    $query .= " AND t.subjects LIKE ?";
}
if ($level) {
    $query .= " AND t.teaching_levels LIKE ?";
}
if ($teaching_mode) {
    $query .= " AND t.teaching_mode = ?";
}
if ($experience > 0) {
    $query .= " AND t.experience_years >= ?";
}
if ($hourly_rate > 0) {
    $query .= " AND t.hourly_rate <= ?";
}

$query .= " LIMIT ?, ?";
$stmt = $conn->prepare($query);

$params = [];
$types = '';
if ($location) {
    $params[] = "%$location%";
    $types .= 's';
}
if ($subject) {
    $params[] = "%$subject%";
    $types .= 's';
}
if ($level) {
    $params[] = "%$level%";
    $types .= 's';
}
if ($teaching_mode) {
    $params[] = $teaching_mode;
    $types .= 's';
}
if ($experience > 0) {
    $params[] = $experience;
    $types .= 'i';
}
if ($hourly_rate > 0) {
    $params[] = $hourly_rate;
    $types .= 'i';
}
$params[] = $offset;
$params[] = $per_page;
$types .= 'ii';

$stmt->bind_param($types, ...$params);
$stmt->execute();
$tutors_result = $stmt->get_result();

// Lấy tổng số lượng gia sư để tính số trang
$total_query = "SELECT COUNT(*) AS total FROM tutors WHERE status = 'active'";
$total_result = $conn->query($total_query);
$total_tutors = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_tutors / $per_page);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm kiếm Gia sư</title>
    <link rel="stylesheet" href="../style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
        <h2>Nhập thông tin để tìm kiếm gia sư phù hợp</h2>
        <form id="search_form">
            <label for="location">Địa điểm:</label>
            <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($location); ?>" placeholder="Nhập địa chỉ">

            <label for="subject">Môn học:</label>
            <input type="text" id="subject" name="subject" value="<?php echo htmlspecialchars($subject); ?>" placeholder="Ví dụ: Toán, Lý, Hóa">

            <label for="level">Cấp học:</label>
            <input type="text" id="level" name="level" value="<?php echo htmlspecialchars($level); ?>" placeholder="Ví dụ: Tiểu học, THCS, THPT">

            <label for="teaching_mode">Hình thức dạy học:</label>
            <select id="teaching_mode" name="teaching_mode">
                <option value="">-- Chọn --</option>
                <option value="online" <?php echo ($teaching_mode == 'online') ? 'selected' : ''; ?>>Online</option>
                <option value="offline" <?php echo ($teaching_mode == 'offline') ? 'selected' : ''; ?>>Offline</option>
                <option value="both" <?php echo ($teaching_mode == 'both') ? 'selected' : ''; ?>>Cả hai</option>
            </select>

            <label for="experience">Kinh nghiệm (năm):</label>
            <input type="number" id="experience" name="experience" value="<?php echo $experience; ?>" min="0">

            <label for="hourly_rate">Mức học phí tối đa:</label>
            <input type="number" id="hourly_rate" name="hourly_rate" value="<?php echo $hourly_rate; ?>" min="0">

            <button type="submit">Tìm kiếm</button>
        </form>

        <h2>Danh sách Gia sư</h2>
        <div id="tutors-grid" class="tutors-grid">
    <?php while ($tutor = $tutors_result->fetch_assoc()): ?>
        <div class="tutor-card">
            <img src="<?php echo htmlspecialchars($tutor['profile_picture'] ?? '../images/default-avatar.png'); ?>" alt="Profile Picture">
            <h3><?php echo htmlspecialchars($tutor['name'] ?? ''); ?></h3>
            <p>Môn dạy: <?php echo htmlspecialchars($tutor['subjects'] ?? ''); ?></p>
            <p>Địa điểm: <?php echo htmlspecialchars($tutor['address'] ?? ''); ?></p>
            <p>Cấp dạy: <?php echo htmlspecialchars($tutor['teaching_levels'] ?? ''); ?></p>
            <p>Điểm đánh giá: <?php echo round($tutor['rating'] ?? 0, 2); ?>/5</p>
            <a href="tutor_profile.php?tutor_id=<?php echo $tutor['tutor_id']; ?>" class="btn">Xem hồ sơ</a>
        </div>
    <?php endwhile; ?>
</div>


        <div class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>" class="<?php echo ($i === $page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
        </div>
    </main>

    <script>
        $(document).ready(function() {
            // Khi form tìm kiếm được gửi
            $('#search_form').submit(function(e) {
                e.preventDefault(); // Ngừng việc gửi form chuẩn

                // Lấy dữ liệu từ form
                var formData = $(this).serialize();

                // Gửi yêu cầu AJAX
                $.ajax({
                    type: 'GET',
                    url: 'search_tutors.php',
                    data: formData,
                    success: function(response) {
                        // Cập nhật danh sách gia sư
                        $('#tutors-grid').html($(response).find('#tutors-grid').html());
                    }
                });
            });
        });
    </script>
        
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
