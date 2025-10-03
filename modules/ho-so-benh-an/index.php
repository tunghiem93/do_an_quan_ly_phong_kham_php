<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'HoSoBenhAnService.php';

$hsbaService = new HoSoBenhAnService($conn);

// Xử lý xóa qua GET
if (isset($_GET['delete'])) {
    $hsbaService->deleteHoSoBenhAn($_GET['delete']);
    header("Location: index.php");
    exit;
}

$list = $hsbaService->getAllHoSoBenhAn();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>Danh sách hồ sơ bệnh án</h2>
    <a class="btn btn-success mb-3" href="add.php">+ Thêm hồ sơ bệnh án</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Mã số bệnh án</th>
                <th>Tên bệnh nhân</th>
                <th>Bác sĩ phụ trách</th>
                <th>Chẩn đoán</th>
                <th>Phác đồ điều trị</th>
                <th>Ngày tạo</th>
                <th>Ngày cập nhật</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($list as $hsba): ?>
            <tr>
                <td><?= $hsba['id'] ?></td>
                <td><?= htmlspecialchars($hsba['ma_so_benh_an']) ?></td>
                <td><?= htmlspecialchars($hsba['ten_benh_nhan']) ?></td>
                <td><?= htmlspecialchars($hsba['ten_bac_si']) ?></td>
                <td><?= htmlspecialchars($hsba['chan_doan']) ?></td>
                <td><?= htmlspecialchars($hsba['phac_do_dieu_tri']) ?></td>
                <td><?= htmlspecialchars($hsba['ngay_tao']) ?></td>
                <td><?= htmlspecialchars($hsba['ngay_cap_nhat']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $hsba['id'] ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen"></i> Sửa</a>
                    <a href="delete.php?id=<?= $hsba['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa hồ sơ này?');"><i class="fa-solid fa-trash"></i> Xóa</a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>