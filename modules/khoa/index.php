<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'KhoaService.php';

$khoaService = new KhoaService($conn);

// Xử lý xóa qua GET (nên xác thực trước khi xóa thật)
if (isset($_GET['delete'])) {
    $khoaService->deleteKhoa($_GET['delete']);
    header("Location: index.php");
    exit;
}

$khoaList = $khoaService->getAllKhoa();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>Danh sách khoa</h2>
    <a class="btn btn-success mb-3" href="add.php">+ Thêm khoa</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên khoa</th>
                <th>Mô tả</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($khoaList as $khoa): ?>
            <tr>
                <td><?= $khoa['id'] ?></td>
                <td><?= htmlspecialchars($khoa['ten_khoa']) ?></td>
                <td><?= htmlspecialchars($khoa['mo_ta']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $khoa['id'] ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen"></i> Sửa</a>
                    <a href="delete.php?id=<?= $khoa['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa khoa này?');"><i class="fa-solid fa-trash"></i> Xóa</a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>