<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh Sách Giảng Viên</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* NÂNG CẤP ẢNH TRONG BẢNG */
        .gv-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 16px;
            border: 4px solid #e9ecef;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            cursor: pointer;
        }
        .gv-img:hover {
            transform: scale(1.15);
            box-shadow: 0 12px 25px rgba(0,0,0,0.2);
            border-color: #667eea;
        }

        /* CẢI THIỆN BẢNG */
        .table-wrapper {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 18px 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.95rem;
        }

        td {
            padding: 16px 12px;
            vertical-align: middle;
            font-size: 1rem;
        }

        tr:hover {
            background: linear-gradient(to right, #f8f9fa, #e9ecef);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        /* NÚT SỬA / XÓA ĐẸP HƠN */
        .actions a {
            display: inline-block;
            padding: 10px 16px;
            margin: 0 6px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            min-width: 70px;
            text-align: center;
        }

        .actions a.edit {
            background: linear-gradient(to right, #ffc107, #ffb300);
            color: #212529;
            box-shadow: 0 3px 10px rgba(255,193,7,0.3);
        }
        .actions a.edit:hover {
            background: #e0a800;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(255,193,7,0.4);
        }

        .actions a.delete {
            background: linear-gradient(to right, #dc3545, #c82333);
            color: white;
            box-shadow: 0 3px 10px rgba(220,53,69,0.3);
        }
        .actions a.delete:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(220,53,69,0.4);
        }

        /* RESPONSIVE - ẢNH TO TRÊN MOBILE */
        @media (max-width: 768px) {
            .gv-img {
                width: 100px;
                height: 100px;
            }
            td { padding: 12px; }
            .actions a {
                display: block;
                margin: 8px 0;
                padding: 12px;
                border-radius: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>DANH SÁCH GIẢNG VIÊN</h1>
            <p style="font-size:1.1rem; opacity:0.9;">Tổng cộng: 
                <strong>
                    <?php
                    $count = $conn->query("SELECT COUNT(*) as total FROM GiangVien")->fetch_assoc()['total'];
                    echo $count;
                    ?>
                </strong> giảng viên
            </p>
        </header>

        <div class="card">
            <div class="card-header">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap;">
                    <span>Danh sách giảng viên</span>
                </div>
            </div>
            <div class="card-body">
                <div class="table-wrapper">
                    <?php
                    $result = $conn->query("SELECT * FROM GiangVien ORDER BY MaGV");
                    if ($result->num_rows > 0):
                    ?>
                    <table>
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Mã GV</th>
                                <th>Họ tên</th>
                                <th>Ảnh</th>
                                <th>Số lớp</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $stt = 1; while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td data-label="STT"><strong><?= $stt++ ?></strong></td>
                                <td data-label="Mã GV">
                                    <span style="background:#667eea;color:white;padding:6px 12px;border-radius:50px;font-weight:600;">
                                        <?= htmlspecialchars($row['MaGV']) ?>
                                    </span>
                                </td>
                                <td data-label="Họ tên" style="font-weight:600; color:#2c3e50;">
                                    <?= htmlspecialchars($row['HoTen']) ?>
                                </td>
                                <td data-label="Ảnh" style="text-align:center;">
                                    <img src="<?= htmlspecialchars($row['HinhAnh']) ?>" 
                                         class="gv-img"
                                         onerror="this.src='uploads/default.jpg'" 
                                         alt="Ảnh <?= htmlspecialchars($row['HoTen']) ?>"
                                         title="Click để xem lớn">
                                </td>
                                <td data-label="Số lớp">
                                    <span style="background:#28a745;color:white;padding:8px 14px;border-radius:50px;font-weight:600;">
                                        <?= $row['TongSoLop'] ?>
                                    </span>
                                </td>
                                <td data-label="Thao tác" class="actions">
                                    <a href="edit_giangvien.php?MaGV=<?= urlencode($row['MaGV']) ?>" class="edit">
                                        Sửa
                                    </a>
                                    <a href="delete_giangvien.php?MaGV=<?= urlencode($row['MaGV']) ?>" 
                                       class="delete" 
                                       onclick="return confirm('Xóa giảng viên <?= htmlspecialchars($row['HoTen']) ?>?')">
                                        Xóa
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <div style="text-align:center; padding:50px; color:#6c757d; font-size:1.1rem;">
                        <p>Chưa có giảng viên nào.</p>
                        <a href="index.php" class="btn btn-success" style="margin-top:15px;">Thêm ngay!</a>
                    </div>
                    <?php endif; ?>
                </div>

                <div style="text-align:center; margin-top:25px;">
                    <a href="index.php" class="btn btn-primary">Quay Lại Thêm Giảng Viên</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>