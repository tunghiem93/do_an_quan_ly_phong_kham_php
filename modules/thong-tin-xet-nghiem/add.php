<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'ThongTinXetNghiemService.php';

// Lấy danh sách hồ sơ bệnh án để hiển thị select
$hoSos = $conn->query("SELECT hsba.id, bn.ma_so_benh_an, tk_bn.ho_va_ten 
    FROM ho_so_benh_an hsba 
    JOIN benh_nhan bn ON hsba.benh_nhan_id = bn.id 
    JOIN tai_khoan tk_bn ON bn.tai_khoan_id = tk_bn.id 
    ORDER BY hsba.id DESC");

$xnService = new ThongTinXetNghiemService($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($xnService->createThongTinXetNghiem($_POST)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Không thể thêm xét nghiệm!";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>+ Thêm thông tin xét nghiệm</h2>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Hồ sơ bệnh án</label>
            <select name="ho_so_benh_an_id" class="form-select" required>
                <option value="">-- Chọn hồ sơ --</option>
                <?php while($hs = $hoSos->fetch_assoc()): ?>
                <option value="<?= $hs['id'] ?>"><?= htmlspecialchars($hs['id']) ?> - <?= htmlspecialchars($hs['ma_so_benh_an']) ?> (<?= htmlspecialchars($hs['ho_va_ten']) ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Loại xét nghiệm</label>
            <input type="text" name="loai_xet_nghiem" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Thời gian xét nghiệm</label>
            <input type="datetime-local" name="thoi_gian_xet_nghiem" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kết quả</label>
            <textarea name="ket_qua" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Thêm mới</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>