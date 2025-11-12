<?php include 'config.php'; ?>

<?php
$message = '';

// LẤY MÃ CŨ TỪ URL
if (!isset($_GET['MaGV'])) {
    die("Thiếu mã giảng viên!");
}
$oldMaGV = trim($_GET['MaGV']);

// LẤY DỮ LIỆU HIỆN TẠI
$stmt = $conn->prepare("SELECT * FROM GiangVien WHERE MaGV = ?");
$stmt->bind_param("s", $oldMaGV);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
    die("Không tìm thấy giảng viên!");
}
$row = $result->fetch_assoc();

// XỬ LÝ CẬP NHẬT
if (isset($_POST['submit'])) {
    $newMaGV = trim($_POST['MaGV']);
    $hoTen = trim($_POST['HoTen']);
    $tongSoLop = (int)$_POST['TongSoLop'];
    $hinhAnh = $row['HinhAnh'];

    // === KIỂM TRA TRÙNG MÃ GV ===
    if ($newMaGV !== $oldMaGV) {
        $check = $conn->prepare("SELECT MaGV FROM GiangVien WHERE MaGV = ?");
        $check->bind_param("s", $newMaGV);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $message = "<div style='color:red; text-align:center; margin:15px 0; padding:10px; background:#ffebee; border-radius:8px;'>
                <strong>Lỗi:</strong> Mã GV <strong>$newMaGV</strong> đã tồn tại! Vui lòng chọn mã khác.
            </div>";
            goto end_update;
        }
    }

    // === UPLOAD ẢNH MỚI ===
    if (!empty($_FILES['HinhAnh']['name'])) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0755, true);

        $ext = strtolower(pathinfo($_FILES["HinhAnh"]["name"], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($ext, $allowed)) {
            $message = "<div style='color:red; text-align:center;'>Chỉ cho phép JPG, PNG, GIF!</div>";
            goto end_update;
        }
        if ($_FILES["HinhAnh"]["size"] > 5000000) {
            $message = "<div style='color:red; text-align:center;'>File quá lớn (tối đa 5MB)!</div>";
            goto end_update;
        }

        $newFile = $target_dir . uniqid('gv_') . '.' . $ext;
        if (move_uploaded_file($_FILES["HinhAnh"]["tmp_name"], $newFile)) {
            if ($row['HinhAnh'] != 'uploads/default.jpg' && file_exists($row['HinhAnh'])) {
                unlink($row['HinhAnh']);
            }
            $hinhAnh = $newFile;
        }
    }

    // === CẬP NHẬT CƠ SỞ DỮ LIỆU ===
    $stmt = $conn->prepare("UPDATE GiangVien SET MaGV = ?, HoTen = ?, HinhAnh = ?, TongSoLop = ? WHERE MaGV = ?");
    $stmt->bind_param("sssis", $newMaGV, $hoTen, $hinhAnh, $tongSoLop, $oldMaGV);
    if ($stmt->execute()) {
        $message = "<div style='color:green; text-align:center; margin:15px 0; padding:10px; background:#e8f5e9; border-radius:8px;'>
            <strong>Thành công!</strong> Cập nhật giảng viên thành công!
        </div>";
        echo "<script>setTimeout(() => { window.location = 'list_giangvien.php'; }, 1500);</script>";
    } else {
        $message = "<div style='color:red; text-align:center;'>Lỗi hệ thống!</div>";
    }

    end_update:
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Giảng Viên</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .current-img { text-align: center; margin: 15px 0; }
        .current-img img { width: 120px; height: 120px; object-fit: cover; border-radius: 12px; border: 3px solid #e9ecef; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .file-input-wrapper { position: relative; overflow: hidden; display: inline-block; width: 100%; }
        .file-input-wrapper input[type=file] { font-size: 100px; position: absolute; left: 0; top: 0; opacity: 0; cursor: pointer; }
        .file-input-label { display: block; padding: 20px; background: #f8f9fa; border: 2px dashed #ced4da; border-radius: 12px; text-align: center; cursor: pointer; transition: all 0.3s; }
        .file-input-label:hover { background: #e9ecef; border-color: #667eea; transform: translateY(-2px); }
        .file-input-label strong { color: #495057; display: block; margin-bottom: 8px; }
        .file-input-label small { color: #6c757d; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="container">
        <header><h1>SỬA THÔNG TIN GIẢNG VIÊN</h1></header>
        <div class="card">
            <div class="card-header">Chỉnh sửa thông tin</div>
            <div class="card-body">
                <?php echo $message; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Mã giảng viên *</label>
                        <input type="text" name="MaGV" value="<?= htmlspecialchars($row['MaGV']) ?>" required maxlength="10" placeholder="VD: GV001">
                    </div>

                    <div class="form-group">
                        <label>Họ tên *</label>
                        <input type="text" name="HoTen" value="<?= htmlspecialchars($row['HoTen']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Ảnh hiện tại</label>
                        <div class="current-img">
                            <img src="<?= htmlspecialchars($row['HinhAnh']) ?>" 
                                 onerror="this.src='uploads/default.jpg'" 
                                 alt="Ảnh hiện tại">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Chọn ảnh mới (nếu muốn thay đổi)</label>
                        <div class="file-input-wrapper">
                            <input type="file" name="HinhAnh" accept="image/*" id="file-input">
                            <label for="file-input" class="file-input-label">
                                <strong>Kéo thả hoặc click để chọn ảnh</strong><br>
                                <small>Chỉ hỗ trợ: JPG, PNG, GIF (tối đa 5MB)</small>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Tổng số lớp *</label>
                        <input type="number" name="TongSoLop" value="<?= $row['TongSoLop'] ?>" min="0" required>
                    </div>

                    <button type="submit" name="submit" class="btn btn-success">Cập Nhật Thông Tin</button>
                </form>

                <div style="text-align:center; margin-top:20px;">
                    <a href="list_giangvien.php" class="btn btn-primary">Quay Lại Danh Sách</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>