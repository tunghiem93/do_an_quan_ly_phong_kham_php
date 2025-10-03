<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'NguoiThanService.php';

// Lấy danh sách bệnh nhân và tài khoản để hiển thị select
$benhNhans = $conn->query("SELECT id, ma_so_benh_an FROM benh_nhan ORDER BY ma_so_benh_an ASC");
$users = $conn->query("SELECT id, ho_va_ten, ten_dang_nhap FROM tai_khoan ORDER BY ho_va_ten ASC");

$nguoiThanService = new NguoiThanService($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($nguoiThanService->createNguoiThan($_POST)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Không thể thêm người thân!";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>+ Thêm người thân bệnh nhân</h2>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Bệnh nhân</label>
            <select name="benh_nhan_id" class="form-select" required>
                <option value="">-- Chọn bệnh nhân --</option>
                <?php while($bn = $benhNhans->fetch_assoc()): ?>
                <option value="<?= $bn['id'] ?>"><?= htmlspecialchars($bn['ma_so_benh_an']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Tài khoản người thân</label>
            <select name="tai_khoan_id" class="form-select" required>
                <option value="">-- Chọn tài khoản --</option>
                <?php while($u = $users->fetch_assoc()): ?>
                <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['ho_va_ten']) ?> (<?= htmlspecialchars($u['ten_dang_nhap']) ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Mối quan hệ</label>
            <input type="text" name="moi_quan_he" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Thêm mới</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>