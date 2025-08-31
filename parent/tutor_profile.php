<?php
session_start();
include('../includes/db.php');

// Kiểm tra xem người dùng có truyền tutor_id không
if (!isset($_GET['tutor_id'])) {
    header("Location: search_results.php");
    exit();
}

$tutor_id = intval($_GET['tutor_id']);

// Xử lý form đánh giá
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rating'])) {
    $rating = intval($_POST['rating']);
    if ($rating >= 1 && $rating <= 5) {
        // Lấy thông tin hiện tại của rating
        $rating_query = "SELECT rating, total_ratings FROM tutors WHERE tutor_id = ?";
        $stmt = $conn->prepare($rating_query);
        $stmt->bind_param('i', $tutor_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $tutor_data = $result->fetch_assoc();

        // Tính lại rating trung bình và tổng số đánh giá
        $current_total_ratings = $tutor_data['total_ratings'] ?? 0;
        $current_rating = $tutor_data['rating'] ?? 0;

        $new_total_ratings = $current_total_ratings + 1;
        $new_avg_rating = (($current_rating * $current_total_ratings) + $rating) / $new_total_ratings;

        // Lưu lại rating mới vào bảng tutors
        $update_rating_query = "UPDATE tutors SET rating = ?, total_ratings = ? WHERE tutor_id = ?";
        $stmt = $conn->prepare($update_rating_query);
        $stmt->bind_param('dii', $new_avg_rating, $new_total_ratings, $tutor_id);
        $stmt->execute();

        // Cập nhật thông tin hiển thị
        $tutor['avg_rating'] = $new_avg_rating;
        $tutor['total_ratings'] = $new_total_ratings;
    }
}


// Lấy thông tin gia sư từ cơ sở dữ liệu
$query = "SELECT * FROM tutors WHERE tutor_id = ? AND status = 'active'";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $tutor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p>Không tìm thấy gia sư.</p>";
    exit();
}

$tutor = $result->fetch_assoc();

// Lấy đánh giá trung bình và số lượt đánh giá
$tutor['avg_rating'] = $rating_data['rating'] ?? 0;
$tutor['total_ratings'] = $rating_data['total_ratings'] ?? 0;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ sơ Gia sư</title>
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
        <div class="profile-container">
            <img src="<?php echo htmlspecialchars($tutor['profile_picture'] ?? '../images/default-avatar.png'); ?>" alt="Profile Picture">
                <h1><?php echo htmlspecialchars($tutor['name'] ?? ''); ?></h1>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($tutor['email'] ?? ''); ?></p>
                <p><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($tutor['phone_number'] ?? ''); ?></p>
                <p><strong>Địa chỉ:</strong> <?php echo nl2br(htmlspecialchars($tutor['address'] ?? '')); ?></p>
                <p><strong>Trình độ học vấn:</strong> <?php echo nl2br(htmlspecialchars($tutor['education'] ?? '')); ?></p>
                <p><strong>Chứng chỉ:</strong> <?php echo nl2br(htmlspecialchars($tutor['certifications'] ?? '')); ?></p>
                <p><strong>Kinh nghiệm (năm):</strong> <?php echo htmlspecialchars($tutor['experience_years'] ?? ''); ?> năm</p>
                <p><strong>Lương theo giờ:</strong> <?php echo number_format($tutor['hourly_rate'] ?? 0, 2); ?> VND</p>
                <p><strong>Các môn học:</strong> <?php echo nl2br(htmlspecialchars($tutor['subjects'] ?? '')); ?></p>
                <p><strong>Các cấp học:</strong> <?php echo nl2br(htmlspecialchars($tutor['teaching_levels'] ?? '')); ?></p>
                <p><strong>Hình thức dạy học:</strong> <?php echo htmlspecialchars($tutor['teaching_mode'] ?? ''); ?></p>
                <p><strong>Ngân hàng:</strong> <?php echo htmlspecialchars($tutor['bank_name'] ?? ''); ?></p>
                <p><strong>Số tài khoản:</strong> <?php echo htmlspecialchars($tutor['bank_account'] ?? ''); ?></p>
                <p><strong>Phương thức liên hệ:</strong> <?php echo htmlspecialchars($tutor['contact_method'] ?? ''); ?></p>
                <p><strong>Chi tiết liên hệ:</strong> <?php echo htmlspecialchars($tutor['contact_detail'] ?? ''); ?></p>
                <div class="rating-summary">
                    <p><strong>Đánh giá trung bình:</strong> <?php echo htmlspecialchars(round($tutor['avg_rating'], 2)); ?>/5 (<?php echo $tutor['total_ratings']; ?> lượt đánh giá)</p>
                </div>

            <!-- Video giới thiệu -->
            <?php if (!empty($tutor['intro_video'])): ?>
                <p><strong>Video giới thiệu:</strong> <a href="<?php echo htmlspecialchars($tutor['intro_video']); ?>" target="_blank">Xem video</a></p>
            <?php endif; ?>

            <!-- Đánh giá sao -->
            <form id="rating-form" method="POST" action="">
                <div class="stars">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <span class="star" data-value="<?php echo $i; ?>">&#9733;</span>
                    <?php endfor; ?>
                </div>
                <input type="hidden" id="rating-value" name="rating" value="0">
                <button type="submit">Gửi đánh giá</button>
            </form>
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const stars = document.querySelectorAll('.star');
            const ratingValue = document.getElementById('rating-value');

            stars.forEach((star, index) => {
                star.addEventListener('mouseover', () => {
                    stars.forEach((s, i) => {
                        // Chỉ làm sáng các ngôi sao từ đầu đến ngôi sao hiện tại
                        s.classList.toggle('hovered', i <= index);
                    });
                });

                star.addEventListener('click', () => {
                    ratingValue.value = star.dataset.value;
                    stars.forEach((s, i) => {
                        s.classList.remove('hovered'); // Xóa hiệu ứng hover khi click
                        s.classList.toggle('selected', i <= index); // Thêm hiệu ứng selected
                    });
                });

                star.addEventListener('mouseout', () => {
                    stars.forEach((s) => {
                        s.classList.remove('hovered'); // Gỡ bỏ hiệu ứng hover khi di chuột ra
                    });

                    // Nếu đã có giá trị đánh giá thì giữ các sao đã chọn
                    const selectedRating = parseInt(ratingValue.value);
                    if (selectedRating > 0) {
                        stars.forEach((s, i) => {
                            if (i < selectedRating) {
                                s.classList.add('selected');
                            }
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>
