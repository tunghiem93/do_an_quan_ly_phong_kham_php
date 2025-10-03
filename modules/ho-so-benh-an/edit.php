<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'HoSoBenhAnService.php';

$hsbaService = new HoSoBenhAnService($conn);
$id = $_GET['id'] ?? 0;
$hsba = $hsbaService->getHoSoBenhAnById($id);

if (!$hsba) {
    die("Không tìm thấy hồ sơ bệnh án.");
}

$benhNhans = $conn->query("SELECT bn.id, bn.ma_so_benh_an, tk.ho_va_ten FROM benh_nhan bn JOIN tai_khoan tk ON bn.tai_khoan_id = tk.id ORDER BY bn.ma_so_benh_an ASC");
$bacSis = $conn->query("SELECT bs.id, tk.ho_va_ten FROM bac_si bs JOIN tai_khoan tk ON bs.tai_khoan_id = tk.id ORDER BY tk.ho_va_ten ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($hsbaService->updateHoSoBenhAn($id, $_POST)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Cập nhật thất bại!";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>- Sửa hồ sơ bệnh án</h2>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Bệnh nhân</label>
            <select name="benh_nhan_id" class="form-select" required>
                <option value="">-- Chọn bệnh nhân --</option>
                <?php while($bn = $benhNhans->fetch_assoc()):
                    $sel = $bn['id'] == $hsba['benh_nhan_id'] ? 'selected' : '';
                ?>
                <option value="<?= $bn['id'] ?>" <?= $sel ?>><?= htmlspecialchars($bn['ma_so_benh_an']) ?> - <?= htmlspecialchars($bn['ho_va_ten']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Bác sĩ phụ trách</label>
            <select name="bac_si_id" class="form-select">
                <option value="">-- Chọn bác sĩ --</option>
                <?php while($bs = $bacSis->fetch_assoc()):
                    $sel = $bs['id'] == $hsba['bac_si_id'] ? 'selected' : '';
                ?>
                <option value="<?= $bs['id'] ?>" <?= $sel ?>><?= htmlspecialchars($bs['ho_va_ten']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Chẩn đoán</label>
            <textarea name="chan_doan" class="form-control" rows="3"><?= htmlspecialchars($hsba['chan_doan']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Phác đồ điều trị</label>
            <textarea name="phac_do_dieu_tri" class="form-control" rows="3"><?= htmlspecialchars($hsba['phac_do_dieu_tri']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>