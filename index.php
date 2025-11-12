<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Giảng Viên</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <

        <?php
        $message = '';
        if (isset($_POST['submit'])) {
            $maGV = trim($_POST['MaGV']);
            $hoTen = trim($_POST['HoTen']);
            $tongSoLop = (int)$_POST['TongSoLop'];

            // === 1. KIỂM TRA TRÙNG MÃ GV ===
            $check = $conn->prepare("SELECT MaGV FROM GiangVien WHERE MaGV = ?");
            $check->bind_param("s", $maGV);
            $check->execute();
            if ($check->get_result()->num_rows > 0) {
                $message = "<div style='color:red; text-align:center; margin:15px 0; padding:12px; background:#ffebee; border-radius:8px;'>
                    <strong>Lỗi:</strong> Mã giảng viên <strong>$maGV</strong> đã tồn tại! Vui lòng chọn mã khác.
                </div>";
                goto end_submit;
            }

            // === 2. XỬ LÝ ẢNH ===
            $hinhAnh = 'uploads/default.jpg';
            if (!empty($_FILES['HinhAnh']['name'])) {
                $target_dir = "uploads/";
                if (!file_exists($target_dir)) {
                    if (!mkdir($target_dir, 0755, true)) {
                        $message = "<div style='color:red;'>Lỗi: Không thể tạo thư mục uploads!</div>";
                        goto end_submit;
                    }
                }

                $ext = strtolower(pathinfo($_FILES["HinhAnh"]["name"], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                if (!in_array($ext, $allowed)) {
                    $message = "<div style='color:red;'>Chỉ cho phép file: JPG, JPEG, PNG, GIF!</div>";
                    goto end_submit;
                }
                if ($_FILES["HinhAnh"]["size"] > 5000000) {
                    $message = "<div style='color:red;'>File quá lớn! Tối đa 5MB.</div>";
                    goto end_submit;
                }

                $hinhAnh = $target_dir . uniqid('gv_') . '.' . $ext;
                if (!move_uploaded_file($_FILES["HinhAnh"]["tmp_name"], $hinhAnh)) {
                    $message = "<div style='color:red;'>Lỗi upload ảnh!</div>";
                    $hinhAnh = 'uploads/default.jpg';
                }
            }

            // === 3. THÊM VÀO CSDL ===
            $stmt = $conn->prepare("INSERT INTO GiangVien (MaGV, HoTen, HinhAnh, TongSoLop) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssi", $maGV, $hoTen, $hinhAnh, $tongSoLop);
            if ($stmt->execute()) {
                $message = "<div style='color:green; text-align:center; margin:15px 0; padding:12px; background:#e8f5e9; border-radius:8px;'>
                    <strong>Thành công!</strong> Đã thêm giảng viên <strong>$hoTen</strong>!
                </div>";
                // Reset form
                $_POST = [];
            } else {
                $message = "<div style='color:red;'>Lỗi hệ thống!</div>";
            }

            end_submit:
        }
        ?>

        <div class="card">
            <div class="card-header">Thêm Giảng Viên Mới</div>
            <div class="card-body">
                <?php echo $message; ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Mã giảng viên *</label>
                        <input type="text" name="MaGV" value="<?= $_POST['MaGV'] ?? '' ?>" required placeholder="VD: GV001" maxlength="10">
                        
                    </div>
                    <div class="form-group">
                        <label>Họ tên *</label>
                        <input type="text" name="HoTen" value="<?= $_POST['HoTen'] ?? '' ?>" required placeholder="VD: Nguyễn Văn A">
                    </div>
                    <div class="form-group">
                        <label>Hình ảnh</label>
                        <input type="file" name="HinhAnh" accept="image/*">
                        <small style="color:#6c757d;">JPG, PNG, GIF (tối đa 5MB)</small>
                    </div>
                    <div class="form-group">
                        <label>Tổng số lớp *</label>
                        <input type="number" name="TongSoLop" value="<?= $_POST['TongSoLop'] ?? '0' ?>" min="0" required>
                    </div>
                    <button type="submit" name="submit" class="btn btn-success">Thêm Giảng Viên</button>
                </form>

                <div style="text-align:center; margin-top:25px;">
                    <a href="list_giangvien.php" class="btn btn-primary">Xem Danh Sách Giảng Viên</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>