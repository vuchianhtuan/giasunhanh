<?php
session_start();
include('../includes/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy dữ liệu từ form
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];
    $education = $_POST['education'];
    $experience_years = $_POST['experience_years'];
    $hourly_rate = $_POST['hourly_rate'];
    $subjects = $_POST['subjects'];
    $teaching_levels = $_POST['teaching_levels'];
    $teaching_mode = $_POST['teaching_mode'];
    $intro_video = $_POST['intro_video'];
    $bank_name = $_POST['bank_name'];
    $bank_account = $_POST['bank_account'];
    $contact_method = $_POST['contact_method'];
    $contact_detail = $_POST['contact_detail'];

    // Kiểm tra nếu người dùng có tải ảnh lên
    $profile_picture = '../uploads/default_avatar.jpg';  // Ảnh mặc định nếu không tải ảnh
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $target_dir = "../uploads/";
        $target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Kiểm tra file ảnh hợp lệ
        if (in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
            if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
                $profile_picture = basename($_FILES["profile_picture"]["name"]);
            }
        }
    } elseif (isset($_POST['profile_picture']) && $_POST['profile_picture'] === '../uploads/default_avatar.jpg') {
        // Nếu gia sư chọn ảnh mặc định
        $profile_picture = '../uploads/default_avatar.jpg';
    }

    // Lưu thông tin vào cơ sở dữ liệu
    $query = "INSERT INTO tutors (name, email, password, phone_number, address, education, experience_years, hourly_rate, subjects, teaching_levels, teaching_mode, profile_picture, intro_video, bank_name, bank_account, contact_method, contact_detail) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssissiissssssiss", $name, $email, $password, $phone_number, $address, $education, $experience_years, $hourly_rate, $subjects, $teaching_levels, $teaching_mode, $profile_picture, $intro_video, $bank_name, $bank_account, $contact_method, $contact_detail);
                   
    if ($stmt->execute()) {
        echo "Đăng ký thành công! Bạn có thể đăng nhập ngay.";
    } else {
        echo "Có lỗi xảy ra. Vui lòng thử lại.";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký Gia Sư</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <a href="../index.php" class="logo-link">
            <div class="logo">
                <img src="../Image/logo.jpg" alt="Logo">
                <h1>
                    <span>GIA</span>
                    <span>SƯ</span>
                    <span>NHANH</span>
                </h1>
            </div>
        </a>
    </header>

    <main>
        <div class="container">
            <div class="left">
                <h2>Xin chào Gia Sư!</h2>
            </div>
        </div>

        <div class="login-container">
            <div class="login-form">
                <form method="POST" action="" enctype="multipart/form-data">
                    <h2>Đăng ký Gia Sư</h2>

                    <label for="name">Tên:</label>
                    <input type="text" name="name" required><br>

                    <label for="email">Email:</label>
                    <input type="email" name="email" required><br>

                    <label for="password">Mật khẩu:</label>
                    <input type="password" name="password" required><br>

                    <label for="phone_number">Số điện thoại:</label>
                    <input type="text" name="phone_number" required><br>

                    <label for="address">Địa chỉ:</label>
                    <input type="text" name="address" required><br>

                    <label for="education">Trình độ học vấn:</label>
                    <input type="text" name="education" required><br>

                    <label for="experience_years">Kinh nghiệm (năm):</label>
                    <input type="number" name="experience_years" required><br>

                    <label for="hourly_rate">Lương theo giờ:</label>
                    <input type="number" name="hourly_rate" required><br>

                    <label for="subjects">Các môn học:</label>
                    <input type="text" name="subjects" required><br>

                    <label for="teaching_levels">Các cấp học:</label>
                    <input type="text" name="teaching_levels" required><br>

                    <label for="teaching_mode">Hình thức dạy học:</label>
                    <select name="teaching_mode">
                        <option value="online">Online</option>
                        <option value="offline">Offline</option>
                        <option value="both">Cả hai</option>
                    </select><br>

                    <!-- Chọn ảnh đại diện -->
                    <label for="profile_picture">Hình ảnh đại diện:</label><br>
                    <input type="file" name="profile_picture" accept="image/*"><br>

                    <!-- Nếu không tải ảnh lên, gia sư có thể chọn ảnh mặc định -->
                    <label for="default_picture">Hoặc chọn ảnh mặc định:</label><br>
                    <input type="radio" name="profile_picture" value="../uploads/default_avatar.jpg" checked><br>

                    <label for="intro_video">Video giới thiệu (URL):</label>
                    <input type="text" name="intro_video"><br>

                    <label for="bank_name">Tên ngân hàng:</label>
                    <input type="text" name="bank_name" required><br>

                    <label for="bank_account">Số tài khoản:</label>
                    <input type="text" name="bank_account" required><br>

                    <label for="contact_method">Hình thức liên hệ với phụ huynh:</label><br>
                    <select name="contact_method" required>
                        <option value="phone">Số điện thoại</option>
                        <option value="facebook">Facebook</option>
                        <option value="zalo">Zalo</option>
                        <option value="telegram">Telegram</option>
                        <option value="email">Email</option>
                    </select><br>

                    <label for="contact_detail">Địa chỉ dẫn tương ứng:</label>
                    <input type="text" name="contact_detail" required><br>

                    <button type="submit">Đăng ký</button>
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
