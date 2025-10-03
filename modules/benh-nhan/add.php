<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'BenhNhanService.php';

// Lấy danh sách tài khoản để hiển thị select
$users = $conn->query("SELECT id, ho_va_ten, ten_dang_nhap FROM tai_khoan ORDER BY ho_va_ten ASC");

$benhNhanService = new BenhNhanService($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($benhNhanService->createBenhNhan($_POST)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Không thể thêm bệnh nhân!";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>+ Thêm bệnh nhân</h2>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Tài khoản</label>
            <select name="tai_khoan_id" class="form-select" required>
                <option value="">-- Chọn tài khoản --</option>
                <?php while($u = $users->fetch_assoc()): ?>
                <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['ho_va_ten']) ?> (<?= htmlspecialchars($u['ten_dang_nhap']) ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Mã số bệnh án</label>
            <input type="text" name="ma_so_benh_an" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Thêm mới</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>