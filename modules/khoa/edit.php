<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'KhoaService.php';

$khoaService = new KhoaService($conn);
$id = $_GET['id'] ?? 0;
$khoa = $khoaService->getKhoaById($id);

if (!$khoa) {
    die("Không tìm thấy khoa.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($khoaService->updateKhoa($id, $_POST)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Cập nhật thất bại!";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>- Sửa khoa</h2>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Tên khoa</label>
            <input type="text" name="ten_khoa" class="form-control" value="<?= htmlspecialchars($khoa['ten_khoa']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Mô tả</label>
            <textarea name="mo_ta" class="form-control" rows="4"><?= htmlspecialchars($khoa['mo_ta']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>