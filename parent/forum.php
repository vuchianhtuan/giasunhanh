<?php
session_start();
include('../includes/db.php');

// Kiểm tra nếu người dùng đã đăng nhập và là Gia sư
if (!isset($_SESSION['parent_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_type = 'parent';
$user_id = $_SESSION['parent_id'];

// Xử lý thêm bài viết
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_post') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (!empty($title) && !empty($content)) {
        $query = "INSERT INTO forum_posts (user_type, user_id, title, content) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("siss", $user_type, $user_id, $title, $content);
        $stmt->execute();
        header("Location: forum.php");
        exit();
    } else {
        $error_message = "Vui lòng điền đầy đủ tiêu đề và nội dung.";
    }
}

// Xử lý thêm bình luận
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_comment') {
    $post_id = intval($_POST['post_id']);
    $comment_content = trim($_POST['comment_content']);

    if (!empty($comment_content)) {
        $query = "INSERT INTO forum_comments (post_id, user_type, user_id, comment_content) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("isss", $post_id, $user_type, $user_id, $comment_content);
        $stmt->execute();
        header("Location: forum.php");
        exit();
    } else {
        $error_message = "Nội dung bình luận không được để trống.";
    }
}

// Lấy danh sách bài viết
$query_posts = "SELECT * FROM forum_posts ORDER BY created_at DESC";
$result_posts = $conn->query($query_posts);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diễn Đàn - Gia Sư</title>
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
            <li><a href="update_profile.php">Cập nhật hồ sơ</a></li>
                <li><a href="search_tutors.php">Tìm gia sư</a></li>
                <li><a href="post_job.php">Tuyển gia sư</a></li>
                <li><a href="view_applications.php">Lớp đang tìm gia sư</a></li>
                <li><a href="view_class_reports.php">Lớp đang học</a></li>
                <li><a href="forum.php">Diễn đàn</a></li>
                <li><a href="logout.php">Đăng xuất</a></li>
        </nav>
    </header>

    <main>
        <form action="forum.php" method="POST">
            <input type="hidden" name="action" value="add_post">
            <label for="title">Tiêu đề:</label>
            <input type="text" id="title" name="title" required>
            <label for="content">Nội dung:</label>
            <textarea id="content" name="content" rows="5" required></textarea>
            <button type="submit">Đăng bài</button>
        </form>
        
        <?php if (!empty($error_message)) echo "<p style='color: red;'>$error_message</p>"; ?>

        <h3>Các bài viết:</h3>
        <?php while ($post = $result_posts->fetch_assoc()): ?>
            <div>
                <h4><?php echo htmlspecialchars($post['title']); ?></h4>
                <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
                <small>Đăng bởi <?php echo $post['user_type']; ?> lúc <?php echo $post['created_at']; ?></small>

                <h5>Bình luận:</h5>
                <?php
                $query_comments = "SELECT * FROM forum_comments WHERE post_id = ? ORDER BY created_at ASC";
                $stmt = $conn->prepare($query_comments);
                $stmt->bind_param("i", $post['post_id']);
                $stmt->execute();
                $result_comments = $stmt->get_result();
                while ($comment = $result_comments->fetch_assoc()):
                ?>
                    <p><?php echo htmlspecialchars($comment['comment_content']); ?> - <small><?php echo $comment['created_at']; ?></small></p>
                <?php endwhile; ?>
                
                <form action="forum.php" method="POST">
                    <input type="hidden" name="action" value="add_comment">
                    <input type="hidden" name="post_id" value="<?php echo $post['post_id']; ?>">
                    <textarea name="comment_content" required></textarea>
                    <button type="submit">Bình luận</button>
                </form>
            </div>
        <?php endwhile; ?>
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
