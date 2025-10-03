<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'ThongTinXetNghiemService.php';

$xnService = new ThongTinXetNghiemService($conn);

// Xử lý xóa qua GET
if (isset($_GET['delete'])) {
    $xnService->deleteThongTinXetNghiem($_GET['delete']);
    header("Location: index.php");
    exit;
}

$list = $xnService->getAllThongTinXetNghiem();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>Danh sách thông tin xét nghiệm</h2>
    <a class="btn btn-success mb-3" href="add.php">+ Thêm xét nghiệm</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Hồ sơ bệnh án</th>
                <th>Bệnh nhân</th>
                <th>Loại xét nghiệm</th>
                <th>Thời gian xét nghiệm</th>
                <th>Kết quả</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($list as $xn): ?>
            <tr>
                <td><?= $xn['id'] ?></td>
                <td><?= htmlspecialchars($xn['ho_so_benh_an_id']) ?> (<?= htmlspecialchars($xn['ma_so_benh_an']) ?>)</td>
                <td><?= htmlspecialchars($xn['ten_benh_nhan']) ?></td>
                <td><?= htmlspecialchars($xn['loai_xet_nghiem']) ?></td>
                <td><?= htmlspecialchars($xn['thoi_gian_xet_nghiem']) ?></td>
                <td><?= htmlspecialchars($xn['ket_qua']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $xn['id'] ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen"></i> Sửa</a>
                    <a href="delete.php?id=<?= $xn['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa thông tin này?');"><i class="fa-solid fa-trash"></i> Xóa</a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>