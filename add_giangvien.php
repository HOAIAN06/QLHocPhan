<?php include 'config.php'; ?>

<?php
if (isset($_POST['submit'])) {
    $maGV = $_POST['MaGV'];
    $hoTen = $_POST['HoTen'];
    $tongSoLop = $_POST['TongSoLop'];

    // Upload ảnh
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    $target_file = $target_dir . basename($_FILES["HinhAnh"]["name"]);
    move_uploaded_file($_FILES["HinhAnh"]["tmp_name"], $target_file);

    // Thêm vào DB
    $sql = "INSERT INTO GiangVien (MaGV, HoTen, HinhAnh, TongSoLop)
            VALUES ('$maGV', '$hoTen', '$target_file', '$tongSoLop')";
    $conn->query($sql);
    echo "<script>alert('Đã thêm giảng viên thành công!');</script>";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm giảng viên</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Thêm giảng viên</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <label>Mã giảng viên:</label>
        <input type="text" name="MaGV" required>

        <label>Họ tên:</label>
        <input type="text" name="HoTen" required>

        <label>Hình ảnh:</label>
        <input type="file" name="HinhAnh" required>

        <label>Tổng số lớp:</label>
        <input type="number" name="TongSoLop" min="0" required>

        <input type="submit" name="submit" value="Thêm giảng viên">
    </form>

    <p><a href="list_giangvien.php">Xem danh sách giảng viên</a></p>
</body>
</html>
