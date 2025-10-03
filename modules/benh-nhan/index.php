<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'BenhNhanService.php';

$benhNhanService = new BenhNhanService($conn);

// Xử lý xóa qua GET
if (isset($_GET['delete'])) {
    $benhNhanService->deleteBenhNhan($_GET['delete']);
    header("Location: index.php");
    exit;
}

$list = $benhNhanService->getAllBenhNhan();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>Danh sách bệnh nhân</h2>
    <a class="btn btn-success mb-3" href="add.php">+ Thêm bệnh nhân</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tài khoản</th>
                <th>Họ và tên</th>
                <th>Mã số bệnh án</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($list as $bn): ?>
            <tr>
                <td><?= $bn['id'] ?></td>
                <td><?= htmlspecialchars($bn['ten_dang_nhap']) ?></td>
                <td><?= htmlspecialchars($bn['ten_benh_nhan']) ?></td>
                <td><?= htmlspecialchars($bn['ma_so_benh_an']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $bn['id'] ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen"></i> Sửa</a>
                    <a href="delete.php?id=<?= $bn['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa bệnh nhân này?');"><i class="fa-solid fa-trash"></i> Xóa</a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>