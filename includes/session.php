<?php
if (isset($_SESSION['tutor_id'])) {
    header("Location: dashboard.php"); // Điều hướng nếu đã đăng nhập
    exit();
}

if (isset($_SESSION['parent_id'])) {
    header("Location: dashboard.php"); // Điều hướng nếu đã đăng nhập
    exit();
}

if (!isset($_SESSION['tutor_id']) && !isset($_SESSION['parent_id'])) {
    header("Location: index.php");
    exit();
}
?>
