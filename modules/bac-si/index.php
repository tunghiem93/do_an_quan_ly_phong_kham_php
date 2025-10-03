<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'BacSiService.php';

$bacSiService = new BacSiService($conn);

// Xử lý xóa qua GET
if (isset($_GET['delete'])) {
    $bacSiService->deleteBacSi($_GET['delete']);
    header("Location: index.php");
    exit;
}

$list = $bacSiService->getAllBacSi();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>Danh sách bác sỹ</h2>
    <a class="btn btn-success mb-3" href="add.php">+ Thêm bác sỹ</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tài khoản</th>
                <th>Họ và tên</th>
                <th>Khoa</th>
                <th>Chức vụ</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($list as $bs): ?>
            <tr>
                <td><?= $bs['id'] ?></td>
                <td><?= htmlspecialchars($bs['ten_dang_nhap']) ?></td>
                <td><?= htmlspecialchars($bs['ten_bac_si']) ?></td>
                <td><?= htmlspecialchars($bs['ten_khoa']) ?></td>
                <td><?= htmlspecialchars($bs['chuc_vu']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $bs['id'] ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen"></i> Sửa</a>
                    <a href="delete.php?id=<?= $bs['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa bác sỹ này?');"><i class="fa-solid fa-trash"></i> Xóa</a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>