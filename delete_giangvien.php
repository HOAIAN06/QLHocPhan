<?php
include 'config.php';

if (isset($_GET['MaGV'])) {
    $maGV = $_GET['MaGV'];

    // Xóa giảng viên
    $sql = "DELETE FROM GiangVien WHERE MaGV='$maGV'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Đã xóa giảng viên thành công!'); window.location='list_giangvien.php';</script>";
    } else {
        echo "Lỗi khi xóa: " . $conn->error;
    }
} else {
    echo "Không tìm thấy mã giảng viên cần xóa!";
}
?>
