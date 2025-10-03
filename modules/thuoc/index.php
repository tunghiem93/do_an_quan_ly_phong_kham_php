<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'ThuocService.php';

$thuocService = new ThuocService($conn);

// Xử lý xóa qua GET
if (isset($_GET['delete'])) {
    $thuocService->deleteThuoc($_GET['delete']);
    header("Location: index.php");
    exit;
}

$list = $thuocService->getAllThuoc();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>Danh sách thuốc</h2>
    <a class="btn btn-success mb-3" href="add.php">+ Thêm thuốc mới</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên thuốc</th>
                <th>Mô tả</th>
                <th>Cách dùng</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($list as $thuoc): ?>
            <tr>
                <td><?= $thuoc['id'] ?></td>
                <td><?= htmlspecialchars($thuoc['ten_thuoc']) ?></td>
                <td><?= htmlspecialchars($thuoc['mo_ta']) ?></td>
                <td><?= htmlspecialchars($thuoc['cach_dung']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $thuoc['id'] ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen"></i> Sửa</a>
                    <a href="delete.php?id=<?= $thuoc['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa thuốc này?');"><i class="fa-solid fa-trash"></i> Xóa</a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>