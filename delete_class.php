<?php
session_start();
include('includes/db.php');

// Kiểm tra nếu người dùng là gia sư hoặc phụ huynh đã đăng nhập
if (!isset($_SESSION['tutor_id']) && !isset($_SESSION['parent_id'])) {
    echo "Bạn chưa đăng nhập.";
    exit();
}

if (isset($_GET['class_id']) && is_numeric($_GET['class_id'])) {
    $class_id = $_GET['class_id'];

    // Xác định xem người dùng là gia sư hay phụ huynh
    if (isset($_SESSION['tutor_id'])) {
        // Kiểm tra xem gia sư có quyền xóa lớp này không
        $tutor_id = $_SESSION['tutor_id'];
        $query = "SELECT * FROM classes WHERE class_id = ? AND tutor_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ii", $class_id, $tutor_id);
    } elseif (isset($_SESSION['parent_id'])) {
        // Kiểm tra xem phụ huynh có quyền xóa lớp này không
        $parent_id = $_SESSION['parent_id'];
        $query = "SELECT * FROM classes WHERE class_id = ? AND parent_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ii", $class_id, $parent_id);
    }

    // Kiểm tra nếu lớp học tồn tại và người dùng có quyền xóa
    if (!$stmt->execute()) {
        echo "Lỗi khi thực thi truy vấn: " . $stmt->error;
        exit();
    }

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Lấy dữ liệu lớp học
        $row = $result->fetch_assoc();
        $delete_status = $row['delete_status'];

        // Kiểm tra trạng thái xóa
        if ($delete_status == 'waiting') {
            // Nếu gia sư nhấn xóa, cập nhật trạng thái là "gia sư đã đồng ý"
            if (isset($_SESSION['tutor_id'])) {
                $update_query = "UPDATE classes SET tutor_agreed = 1 WHERE class_id = ?";
                $update_stmt = $conn->prepare($update_query);
                $update_stmt->bind_param("i", $class_id);
                if (!$update_stmt->execute()) {
                    echo "Lỗi khi cập nhật gia sư đồng ý: " . $update_stmt->error;
                    exit();
                }
            }

            // Nếu phụ huynh nhấn xóa, cập nhật trạng thái là "phụ huynh đã đồng ý"
            if (isset($_SESSION['parent_id'])) {
                $update_query = "UPDATE classes SET parent_agreed = 1 WHERE class_id = ?";
                $update_stmt = $conn->prepare($update_query);
                $update_stmt->bind_param("i", $class_id);
                if (!$update_stmt->execute()) {
                    echo "Lỗi khi cập nhật phụ huynh đồng ý: " . $update_stmt->error;
                    exit();
                }
            }

            // Kiểm tra nếu cả gia sư và phụ huynh đều đồng ý
            $check_status_query = "SELECT * FROM classes WHERE class_id = ? AND tutor_agreed = 1 AND parent_agreed = 1";
            $check_stmt = $conn->prepare($check_status_query);
            $check_stmt->bind_param("i", $class_id);
            if (!$check_stmt->execute()) {
                echo "Lỗi khi kiểm tra trạng thái đồng ý: " . $check_stmt->error;
                exit();
            }

            $check_result = $check_stmt->get_result();

            if ($check_result->num_rows > 0) {
                // Xóa các bản ghi trong bảng class_reports liên quan đến lớp trước
                $delete_reports_query = "DELETE FROM class_reports WHERE class_id = ?";
                $delete_reports_stmt = $conn->prepare($delete_reports_query);
                $delete_reports_stmt->bind_param("i", $class_id);
                if (!$delete_reports_stmt->execute()) {
                    echo "Lỗi khi xóa bản ghi trong class_reports: " . $delete_reports_stmt->error;
                    exit();
                }

                // Xóa lớp học khỏi bảng classes
                $delete_query = "DELETE FROM classes WHERE class_id = ?";
                $delete_stmt = $conn->prepare($delete_query);
                $delete_stmt->bind_param("i", $class_id);
                if (!$delete_stmt->execute()) {
                    echo "Lỗi khi xóa lớp học: " . $delete_stmt->error;
                    exit();
                }

                if ($delete_stmt->affected_rows > 0) {
                    header("Location: view_class_reports.php");
                    exit();
                } else {
                    echo "Không thể xóa lớp học.";
                }
            } else {
                echo "Chờ người còn lại đồng ý xóa lớp.";
            }
        } else {
            echo "Lớp đã được xóa hoặc đang chờ xóa.";
        }
    } else {
        echo "Lớp học không tồn tại hoặc bạn không có quyền xóa lớp này.";
    }
} else {
    echo "Mã lớp không hợp lệ.";
}
?>
