<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'LichHenKhamService.php';

$lhkService = new LichHenKhamService($conn);

// Xử lý xóa qua GET
if (isset($_GET['delete'])) {
    $lhkService->deleteLichHenKham($_GET['delete']);
    header("Location: index.php");
    exit;
}

$list = $lhkService->getAllLichHenKham();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>Danh sách lịch hẹn khám & tái khám</h2>
    <a class="btn btn-success mb-3" href="add.php"> + Thêm lịch hẹn khám</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Bệnh nhân</th>
                <th>Bác sĩ</th>
                <th>Thời gian hẹn</th>
                <th>Trạng thái</th>
                <th>Ghi chú</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($list as $lhk): ?>
            <tr>
                <td><?= $lhk['id'] ?></td>
                <td><?= htmlspecialchars($lhk['ma_so_benh_an']) ?> - <?= htmlspecialchars($lhk['ten_benh_nhan']) ?></td>
                <td><?= htmlspecialchars($lhk['ten_bac_si']) ?></td>
                <td><?= htmlspecialchars($lhk['thoi_gian_hen']) ?></td>
                <td><?= htmlspecialchars($lhk['trang_thai']) ?></td>
                <td><?= htmlspecialchars($lhk['ghi_chu']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $lhk['id'] ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen"></i> Sửa</a>
                    <a href="delete.php?id=<?= $lhk['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa lịch hẹn này?');"><i class="fa-solid fa-trash"></i> Xóa</a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>