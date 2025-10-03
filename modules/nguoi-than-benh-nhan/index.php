<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'NguoiThanService.php';

$nguoiThanService = new NguoiThanService($conn);

// Xử lý xóa qua GET
if (isset($_GET['delete'])) {
    $nguoiThanService->deleteNguoiThan($_GET['delete']);
    header("Location: index.php");
    exit;
}

$list = $nguoiThanService->getAllNguoiThan();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>Danh sách người thân bệnh nhân</h2>
    <a class="btn btn-success mb-3" href="add.php">+ Thêm người thân</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Mã số bệnh án</th>
                <th>Tên người thân</th>
                <th>Tài khoản</th>
                <th>Mối quan hệ</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($list as $nt): ?>
            <tr>
                <td><?= $nt['id'] ?></td>
                <td><?= htmlspecialchars($nt['ma_so_benh_an']) ?></td>
                <td><?= htmlspecialchars($nt['ten_nguoi_than']) ?></td>
                <td><?= htmlspecialchars($nt['ten_dang_nhap']) ?></td>
                <td><?= htmlspecialchars($nt['moi_quan_he']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $nt['id'] ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen"></i> Sửa</a>
                    <a href="delete.php?id=<?= $nt['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa người thân này?');"><i class="fa-solid fa-trash"></i> Xóa</a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>