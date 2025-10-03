<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'KhoaService.php';

$khoaService = new KhoaService($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($khoaService->createKhoa($_POST)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Không thể thêm khoa mới!";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>+ Thêm khoa mới</h2>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Tên khoa</label>
            <input type="text" name="ten_khoa" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mô tả</label>
            <textarea name="mo_ta" class="form-control" rows="4"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Thêm mới</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>