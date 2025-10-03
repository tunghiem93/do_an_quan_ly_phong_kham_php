<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'TienTrinhDieuTriService.php';

$ttdtService = new TienTrinhDieuTriService($conn);

// Xử lý xóa qua GET
if (isset($_GET['delete'])) {
    $ttdtService->deleteTienTrinhDieuTri($_GET['delete']);
    header("Location: index.php");
    exit;
}

$list = $ttdtService->getAllTienTrinhDieuTri();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>Danh sách tiến trình điều trị</h2>
    <a class="btn btn-success mb-3" href="add.php">+ Thêm tiến trình điều trị</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Hồ sơ bệnh án</th>
                <th>Bệnh nhân</th>
                <th>Người cập nhật</th>
                <th>Thời gian cập nhật</th>
                <th>Ghi chú</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($list as $tt): ?>
            <tr>
                <td><?= $tt['id'] ?></td>
                <td><?= htmlspecialchars($tt['ho_so_benh_an_id']) ?> (<?= htmlspecialchars($tt['ma_so_benh_an']) ?>)</td>
                <td><?= htmlspecialchars($tt['ten_benh_nhan']) ?></td>
                <td><?= htmlspecialchars($tt['ten_nguoi_cap_nhat']) ?></td>
                <td><?= htmlspecialchars($tt['thoi_gian_cap_nhat']) ?></td>
                <td><?= htmlspecialchars($tt['ghi_chu']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $tt['id'] ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen"></i> Sửa</a>
                    <a href="delete.php?id=<?= $tt['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa tiến trình này?');"><i class="fa-solid fa-trash"></i> Xóa</a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>