<?php
session_start();
include('../includes/db.php');

// Kiểm tra xem gia sư đã đăng nhập chưa
if (!isset($_SESSION['tutor_id'])) {
    header("Location: login.php");
    exit();
}

$tutor_id = $_SESSION['tutor_id'];

// Lấy thông tin gia sư từ cơ sở dữ liệu
$query = "SELECT * FROM tutors WHERE tutor_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $tutor_id);
$stmt->execute();
$result = $stmt->get_result();
$tutor = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Nhận dữ liệu từ form
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];
    $education = $_POST['education'];
    $certifications = $_POST['certifications'];
    $experience_years = $_POST['experience_years'];
    $hourly_rate = $_POST['hourly_rate'];
    $subjects = $_POST['subjects'];
    $teaching_levels = $_POST['teaching_levels'];
    $teaching_mode = $_POST['teaching_mode'];
    $bank_name = $_POST['bank_name'];
    $bank_account = $_POST['bank_account'];
    $contact_method = $_POST['contact_method'];
    $contact_detail = $_POST['contact_detail'];
    $profile_picture = '';

    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        // Lấy thông tin file ảnh
        $profile_picture_tmp = $_FILES['profile_picture']['tmp_name'];
        $profile_picture_name = $_FILES['profile_picture']['name'];
        $profile_picture_ext = pathinfo($profile_picture_name, PATHINFO_EXTENSION);
    
        // Kiểm tra định dạng ảnh hợp lệ (ví dụ jpg, png, jpeg)
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array(strtolower($profile_picture_ext), $allowed_extensions)) {
            // Đặt tên file mới và lưu vào thư mục "uploads"
            $new_profile_picture_name = "profile_" . time() . "." . $profile_picture_ext;
            $profile_picture_path = "../uploads/" . $new_profile_picture_name;
        } else {
            echo "<script>alert('Chỉ chấp nhận các định dạng ảnh JPG, JPEG, PNG, GIF');</script>";
            exit();
        }
    } else {
        // Nếu không có ảnh mới, giữ nguyên ảnh cũ
        $profile_picture = isset($tutor['profile_picture']) ? $tutor['profile_picture'] : '';
    }
    
    $intro_video = $_POST['intro_video'];

    // Xử lý ảnh đại diện (nếu có)
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        // Lấy thông tin file ảnh
        $profile_picture_tmp = $_FILES['profile_picture']['tmp_name'];
        $profile_picture_name = $_FILES['profile_picture']['name'];
        $profile_picture_ext = pathinfo($profile_picture_name, PATHINFO_EXTENSION);

        // Kiểm tra định dạng ảnh hợp lệ
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array(strtolower($profile_picture_ext), $allowed_extensions)) {
            echo "<script>alert('Chỉ chấp nhận các định dạng ảnh: JPG, JPEG, PNG, GIF');</script>";
            exit();
        }

        // Đặt tên file mới và lưu vào thư mục "uploads"
        $new_profile_picture_name = "profile_" . time() . "." . $profile_picture_ext;
        $profile_picture_path = "../uploads/" . $new_profile_picture_name;

        // Di chuyển file ảnh từ thư mục tạm tới thư mục uploads
        if (move_uploaded_file($profile_picture_tmp, $profile_picture_path)) {
            // Cập nhật đường dẫn ảnh vào cơ sở dữ liệu
            $profile_picture = $profile_picture_path;
        } else {
            echo "<script>alert('Lỗi khi tải ảnh lên!');</script>";
            exit();
        }
    } else {
        // Nếu không có ảnh mới thì giữ nguyên ảnh cũ
        $profile_picture = $tutor['profile_picture'];
    }

    // Cập nhật thông tin vào cơ sở dữ liệu
    $update_query = "UPDATE tutors SET name = ?, email = ?, phone_number = ?, address = ?, education = ?, certifications = ?, experience_years = ?, hourly_rate = ?, subjects = ?, teaching_levels = ?, teaching_mode = ?, bank_name = ?, bank_account = ?, contact_method = ?, contact_detail = ?, profile_picture = ?, intro_video = ?, updated_at = CURRENT_TIMESTAMP WHERE tutor_id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("ssssssissssssssssi", $name, $email, $phone_number, $address, $education, $certifications, $experience_years, $hourly_rate, $subjects, $teaching_levels, $teaching_mode, $bank_name, $bank_account, $contact_method, $contact_detail, $profile_picture, $intro_video, $tutor_id);

    if ($stmt->execute()) {
        echo "<script>alert('Cập nhật hồ sơ thành công!');</script>";

        // Lấy lại thông tin sau khi cập nhật
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $tutor_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $tutor = $result->fetch_assoc();
    } else {
        echo "<script>alert('Có lỗi xảy ra, vui lòng thử lại sau!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật Hồ Sơ Gia Sư</title>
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
        <div class="container">
            <div class="form-wrapper">
                <h2>Cập nhật hồ sơ gia sư</h2>
                <form method="POST" action="" enctype="multipart/form-data">
                    <label for="name">Tên:</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($tutor['name']?? 'Không có'); ?>" required><br>

                    <label for="email">Email:</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($tutor['email']?? 'Không có'); ?>" required><br>

                    <label for="phone_number">Số điện thoại:</label>
                    <input type="text" name="phone_number" value="<?php echo htmlspecialchars($tutor['phone_number']?? 'Không có'); ?>" required><br>

                    <label for="address">Địa chỉ:</label>
                    <input type="text" name="address" value="<?php echo htmlspecialchars($tutor['address']?? 'Không có'); ?>"><br>

                    <label for="education">Trình độ học vấn:</label>
                    <input type="text" name="education" value="<?php echo htmlspecialchars($tutor['education']?? 'Không có'); ?>"><br>

                    <label for="certifications">Chứng chỉ:</label>
                    <input type="text" name="certifications" value="<?php echo htmlspecialchars($tutor['certifications']?? 'Không có'); ?>"><br>

                    <label for="experience_years">Kinh nghiệm (năm):</label>
                    <input type="number" name="experience_years" value="<?php echo htmlspecialchars($tutor['experience_years']?? 'Không có'); ?>" min="0"><br>

                    <label for="hourly_rate">Lương theo giờ:</label>
                    <input type="number" name="hourly_rate" value="<?php echo htmlspecialchars($tutor['hourly_rate']?? 'Không có'); ?>" min="0" step="1000"><br>

                    <label for="subjects">Các môn học:</label>
                    <input type="text" name="subjects" value="<?php echo htmlspecialchars($tutor['subjects']?? 'Không có'); ?>"><br>

                    <label for="teaching_levels">Các cấp học:</label>
                    <input type="text" name="teaching_levels" value="<?php echo htmlspecialchars($tutor['teaching_levels']?? 'Không có'); ?>" placeholder="VD: Tiểu học, THCS, THPT"><br>

                    <label for="teaching_mode">Hình thức dạy học:</label>
                    <select name="teaching_mode">
                        <option value="online" <?php echo $tutor['teaching_mode'] == 'online' ? 'selected' : ''; ?>>Online</option>
                        <option value="offline" <?php echo $tutor['teaching_mode'] == 'offline' ? 'selected' : ''; ?>>Offline</option>
                        <option value="both" <?php echo $tutor['teaching_mode'] == 'both' ? 'selected' : ''; ?>>Cả hai</option>
                    </select><br>
                        
                    <label for="bank_name">Tên ngân hàng:</label>
                    <input type="text" name="bank_name" value="<?php echo htmlspecialchars($tutor['bank_name'] ?? ''); ?>" placeholder="VD: Vietcombank" required><br>

                    <label for="bank_account">Số tài khoản ngân hàng:</label>
                    <input type="text" name="bank_account" value="<?php echo htmlspecialchars($tutor['bank_account'] ?? ''); ?>" placeholder="VD: 1234567890" required><br>

                    <label for="contact_method">Hình thức liên hệ:</label>
                    <select name="contact_method" required>
                        <option value="phone" <?php echo ($tutor['contact_method'] == 'phone') ? 'selected' : ''; ?>>Điện thoại</option>
                        <option value="facebook" <?php echo ($tutor['contact_method'] == 'facebook') ? 'selected' : ''; ?>>Facebook</option>
                        <option value="zalo" <?php echo ($tutor['contact_method'] == 'zalo') ? 'selected' : ''; ?>>Zalo</option>
                        <option value="telegram" <?php echo ($tutor['contact_method'] == 'telegram') ? 'selected' : ''; ?>>Telegram</option>
                        <option value="email" <?php echo ($tutor['contact_method'] == 'email') ? 'selected' : ''; ?>>Email</option>
                    </select><br>

                     <label for="contact_detail">Chi tiết liên hệ:</label>
                     <input type="text" name="contact_detail" value="<?php echo htmlspecialchars($tutor['contact_detail'] ?? ''); ?>" placeholder="VD: Số điện thoại hoặc link liên hệ" required><br>


                    <label for="profile_picture">Hình ảnh đại diện:</label>
                    <input type="file" name="profile_picture" accept="image/*"><br>

                    <label for="intro_video">Video giới thiệu (URL):</label>
                    <input type="text" name="intro_video" value="<?php echo htmlspecialchars($tutor['intro_video']); ?>"><br>

                    <button type="submit">Cập nhật</button>
                </form>
            </div>

            <div class="profile-status">
                <h3>Trạng thái hồ sơ</h3>
                <table border="1">
                    <tr><th>Tên</th><td><?php echo htmlspecialchars($tutor['name']?? 'Không có'); ?></td></tr>
                    <tr><th>Email</th><td><?php echo htmlspecialchars($tutor['email']?? 'Không có'); ?></td></tr>
                    <tr><th>Số điện thoại</th><td><?php echo htmlspecialchars($tutor['phone_number']?? 'Không có'); ?></td></tr>
                    <tr><th>Địa chỉ</th><td><?php echo htmlspecialchars($tutor['address']?? 'Không có'); ?></td></tr>
                    <tr><th>Trình độ học vấn</th><td><?php echo htmlspecialchars($tutor['education']?? 'Không có'); ?></td></tr>
                    <tr><th>Chứng chỉ</th><td><?php echo htmlspecialchars($tutor['certifications']?? 'Không có'); ?></td></tr>
                    <tr><th>Kinh nghiệm (năm)</th><td><?php echo htmlspecialchars($tutor['experience_years']?? 'Không có'); ?></td></tr>
                    <tr><th>Lương theo giờ</th><td><?php echo htmlspecialchars($tutor['hourly_rate']?? 'Không có'); ?></td></tr>
                    <tr><th>Các môn học</th><td><?php echo htmlspecialchars($tutor['subjects']?? 'Không có'); ?></td></tr>
                    <tr><th>Các cấp học</th><td><?php echo htmlspecialchars($tutor['teaching_levels']?? 'Không có'); ?></td></tr>
                    <tr><th>Hình thức dạy học</th><td><?php echo htmlspecialchars($tutor['teaching_mode']?? 'Không có'); ?></td></tr>
                    <tr><th>Tên ngân hàng</th><td><?php echo htmlspecialchars($tutor['bank_name'] ?? ''); ?></td></tr>
                    <tr><th>Số tài khoản ngân hàng</th><td><?php echo htmlspecialchars($tutor['bank_account'] ?? ''); ?></td></tr>
                    <tr><th>Hình thức liên hệ</th><td><?php echo htmlspecialchars($tutor['contact_method'] ?? ''); ?></td></tr>
                    <tr><th>Chi tiết liên hệ</th><td><?php echo htmlspecialchars($tutor['contact_detail'] ?? ''); ?></td></tr>
                    <tr><th>Hình ảnh đại diện</th><td><img src="<?php echo htmlspecialchars($tutor['profile_picture']); ?>" alt="Profile Picture" style="width:100px;"></td></tr>
                    <tr><th>Video giới thiệu</th><td><a href="<?php echo htmlspecialchars($tutor['intro_video']); ?>" target="_blank">Xem video</a></td></tr>
                </table>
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
