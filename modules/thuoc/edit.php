<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'ThuocService.php';

$thuocService = new ThuocService($conn);
$id = $_GET['id'] ?? 0;
$thuoc = $thuocService->getThuocById($id);

if (!$thuoc) {
    die("Không tìm thấy thuốc.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($thuocService->updateThuoc($id, $_POST)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Cập nhật thất bại!";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>- Sửa thuốc</h2>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Tên thuốc</label>
            <input type="text" name="ten_thuoc" class="form-control" value="<?= htmlspecialchars($thuoc['ten_thuoc']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Mô tả</label>
            <textarea name="mo_ta" class="form-control" rows="3"><?= htmlspecialchars($thuoc['mo_ta']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Cách dùng</label>
            <textarea name="cach_dung" class="form-control" rows="3"><?= htmlspecialchars($thuoc['cach_dung']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>