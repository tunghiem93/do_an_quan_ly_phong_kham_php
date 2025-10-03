<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'NhanVienYTeService.php';

$nvytService = new NhanVienYTeService($conn);

// Xử lý xóa qua GET
if (isset($_GET['delete'])) {
    $nvytService->deleteNhanVienYTe($_GET['delete']);
    header("Location: index.php");
    exit;
}

$list = $nvytService->getAllNhanVienYTe();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>Danh sách nhân viên y tế</h2>
    <a class="btn btn-success mb-3" href="add.php">+ Thêm nhân viên y tế</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tài khoản</th>
                <th>Họ và tên</th>
                <th>Khoa</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($list as $nvyt): ?>
            <tr>
                <td><?= $nvyt['id'] ?></td>
                <td><?= htmlspecialchars($nvyt['ten_dang_nhap']) ?></td>
                <td><?= htmlspecialchars($nvyt['ten_nhan_vien']) ?></td>
                <td><?= htmlspecialchars($nvyt['ten_khoa']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $nvyt['id'] ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen"></i> Sửa</a>
                    <a href="delete.php?id=<?= $nvyt['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa nhân viên này?');"><i class="fa-solid fa-trash"></i> Xóa</a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>