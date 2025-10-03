<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'NguoiThanService.php';

$nguoiThanService = new NguoiThanService($conn);
$id = $_GET['id'] ?? 0;
$nguoiThan = $nguoiThanService->getNguoiThanById($id);

if (!$nguoiThan) {
    die("Không tìm thấy người thân.");
}

$benhNhans = $conn->query("SELECT id, ma_so_benh_an FROM benh_nhan ORDER BY ma_so_benh_an ASC");
$users = $conn->query("SELECT id, ho_va_ten, ten_dang_nhap FROM tai_khoan ORDER BY ho_va_ten ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($nguoiThanService->updateNguoiThan($id, $_POST)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Cập nhật thất bại!";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>- Sửa người thân bệnh nhân</h2>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Bệnh nhân</label>
            <select name="benh_nhan_id" class="form-select" required>
                <option value="">-- Chọn bệnh nhân --</option>
                <?php while($bn = $benhNhans->fetch_assoc()):
                    $sel = $bn['id'] == $nguoiThan['benh_nhan_id'] ? 'selected' : '';
                ?>
                <option value="<?= $bn['id'] ?>" <?= $sel ?>><?= htmlspecialchars($bn['ma_so_benh_an']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Tài khoản người thân</label>
            <select name="tai_khoan_id" class="form-select" required>
                <option value="">-- Chọn tài khoản --</option>
                <?php while($u = $users->fetch_assoc()):
                    $sel = $u['id'] == $nguoiThan['tai_khoan_id'] ? 'selected' : '';
                ?>
                <option value="<?= $u['id'] ?>" <?= $sel ?>><?= htmlspecialchars($u['ho_va_ten']) ?> (<?= htmlspecialchars($u['ten_dang_nhap']) ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Mối quan hệ</label>
            <input type="text" name="moi_quan_he" class="form-control" value="<?= htmlspecialchars($nguoiThan['moi_quan_he']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>