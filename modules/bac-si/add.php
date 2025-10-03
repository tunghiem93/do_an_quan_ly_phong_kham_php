<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'BacSiService.php';

// Lấy danh sách tài khoản và khoa để hiển thị select
$users = $conn->query("SELECT id, ho_va_ten, ten_dang_nhap FROM tai_khoan ORDER BY ho_va_ten ASC");
$khoas = $conn->query("SELECT id, ten_khoa FROM khoa ORDER BY ten_khoa ASC");

$bacSiService = new BacSiService($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($bacSiService->createBacSi($_POST)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Không thể thêm bác sỹ!";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>+ Thêm bác sỹ</h2>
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
            <label>Khoa</label>
            <select name="khoa_id" class="form-select" required>
                <option value="">-- Chọn khoa --</option>
                <?php while($k = $khoas->fetch_assoc()): ?>
                <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['ten_khoa']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Chức vụ</label>
            <input type="text" name="chuc_vu" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Thêm mới</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>