<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'LichHenKhamService.php';

$lhkService = new LichHenKhamService($conn);
$id = $_GET['id'] ?? 0;
$lhk = $lhkService->getLichHenKhamById($id);

if (!$lhk) {
    die("Không tìm thấy lịch hẹn khám.");
}

$benhNhans = $conn->query("SELECT bn.id, bn.ma_so_benh_an, tk.ho_va_ten FROM benh_nhan bn JOIN tai_khoan tk ON bn.tai_khoan_id = tk.id ORDER BY bn.ma_so_benh_an ASC");
$bacSis = $conn->query("SELECT bs.id, tk.ho_va_ten FROM bac_si bs JOIN tai_khoan tk ON bs.tai_khoan_id = tk.id ORDER BY tk.ho_va_ten ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($lhkService->updateLichHenKham($id, $_POST)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Cập nhật thất bại!";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>- Sửa lịch hẹn khám & tái khám</h2>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label>Bệnh nhân</label>
            <select name="benh_nhan_id" class="form-select" required>
                <option value="">-- Chọn bệnh nhân --</option>
                <?php while($bn = $benhNhans->fetch_assoc()):
                    $sel = $bn['id'] == $lhk['benh_nhan_id'] ? 'selected' : '';
                ?>
                <option value="<?= $bn['id'] ?>" <?= $sel ?>><?= htmlspecialchars($bn['ma_so_benh_an']) ?> - <?= htmlspecialchars($bn['ho_va_ten']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Bác sĩ</label>
            <select name="bac_si_id" class="form-select" required>
                <option value="">-- Chọn bác sĩ --</option>
                <?php while($bs = $bacSis->fetch_assoc()):
                    $sel = $bs['id'] == $lhk['bac_si_id'] ? 'selected' : '';
                ?>
                <option value="<?= $bs['id'] ?>" <?= $sel ?>><?= htmlspecialchars($bs['ho_va_ten']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Thời gian hẹn</label>
            <input type="datetime-local" name="thoi_gian_hen" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($lhk['thoi_gian_hen'])) ?>" required>
        </div>
        <div class="mb-3">
            <label>Trạng thái</label>
            <select name="trang_thai" class="form-select" required>
                <option value="da_dat" <?= $lhk['trang_thai'] == 'da_dat' ? 'selected' : '' ?>>Đã đặt</option>
                <option value="da_huy" <?= $lhk['trang_thai'] == 'da_huy' ? 'selected' : '' ?>>Đã hủy</option>
                <option value="da_kham" <?= $lhk['trang_thai'] == 'da_kham' ? 'selected' : '' ?>>Đã khám</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Ghi chú</label>
            <textarea name="ghi_chu" class="form-control" rows="3"><?= htmlspecialchars($lhk['ghi_chu']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>