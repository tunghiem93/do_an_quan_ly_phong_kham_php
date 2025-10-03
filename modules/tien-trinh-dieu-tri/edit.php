<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'TienTrinhDieuTriService.php';

$ttdtService = new TienTrinhDieuTriService($conn);
$id = $_GET['id'] ?? 0;
$ttdt = $ttdtService->getTienTrinhDieuTriById($id);

if (!$ttdt) {
    die("Không tìm thấy tiến trình điều trị.");
}

$hoSos = $conn->query("SELECT hsba.id, bn.ma_so_benh_an, tk_bn.ho_va_ten 
    FROM ho_so_benh_an hsba 
    JOIN benh_nhan bn ON hsba.benh_nhan_id = bn.id 
    JOIN tai_khoan tk_bn ON bn.tai_khoan_id = tk_bn.id 
    ORDER BY hsba.id DESC");
$users = $conn->query("SELECT id, ho_va_ten, ten_dang_nhap FROM tai_khoan ORDER BY ho_va_ten ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($ttdtService->updateTienTrinhDieuTri($id, $_POST)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Cập nhật thất bại!";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>- Sửa tiến trình điều trị</h2>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Hồ sơ bệnh án</label>
            <select name="ho_so_benh_an_id" class="form-select" required>
                <option value="">-- Chọn hồ sơ --</option>
                <?php while($hs = $hoSos->fetch_assoc()):
                    $sel = $hs['id'] == $ttdt['ho_so_benh_an_id'] ? 'selected' : '';
                ?>
                <option value="<?= $hs['id'] ?>" <?= $sel ?>><?= htmlspecialchars($hs['id']) ?> - <?= htmlspecialchars($hs['ma_so_benh_an']) ?> (<?= htmlspecialchars($hs['ho_va_ten']) ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Người cập nhật</label>
            <select name="nguoi_cap_nhat" class="form-select" required>
                <option value="">-- Chọn người cập nhật --</option>
                <?php while($u = $users->fetch_assoc()):
                    $sel = $u['id'] == $ttdt['nguoi_cap_nhat'] ? 'selected' : '';
                ?>
                <option value="<?= $u['id'] ?>" <?= $sel ?>><?= htmlspecialchars($u['ho_va_ten']) ?> (<?= htmlspecialchars($u['ten_dang_nhap']) ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Ghi chú</label>
            <textarea name="ghi_chu" class="form-control" rows="3"><?= htmlspecialchars($ttdt['ghi_chu']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>