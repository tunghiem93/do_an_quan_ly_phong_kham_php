<?php
session_start();
require_once __DIR__ . '/userService.php';

$userService = new UserService($conn);
$id = $_GET['id'] ?? 0;
$user = $userService->getUserById($id);

if (!$user) {
    die("Không tìm thấy user.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($userService->updateUser($id, $_POST)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Cập nhật thất bại.";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>- Sửa tài khoản</h2>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Tên đăng nhập</label>
            <input type="text" name="ten_dang_nhap" class="form-control" value="<?= htmlspecialchars($user['ten_dang_nhap']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Mật khẩu mới (bỏ trống nếu không đổi)</label>
            <input type="password" name="mat_khau" class="form-control">
        </div>
        <div class="mb-3">
            <label>Họ và tên</label>
            <input type="text" name="ho_va_ten" class="form-control" value="<?= htmlspecialchars($user['ho_va_ten']) ?>">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>">
        </div>
        <div class="mb-3">
            <label>Số điện thoại</label>
            <input type="text" name="so_dien_thoai" class="form-control" value="<?= htmlspecialchars($user['so_dien_thoai']) ?>">
        </div>
        <div class="mb-3">
            <label>Ngày sinh</label>
            <input type="date" name="ngay_sinh" class="form-control" value="<?= htmlspecialchars($user['ngay_sinh']) ?>">
        </div>
        <div class="mb-3">
            <label>Giới tính</label>
            <select name="gioi_tinh" class="form-select">
                <?php 
                $genders = ['nam'=>'Nam','nu'=>'Nữ','khac'=>'Khác'];
                foreach ($genders as $k => $v) {
                    $sel = $k == $user['gioi_tinh'] ? 'selected' : '';
                    echo "<option value='$k' $sel>$v</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Địa chỉ</label>
            <input type="text" name="dia_chi" class="form-control" value="<?= htmlspecialchars($user['dia_chi']) ?>">
        </div>
        <div class="mb-3">
            <label>Vai trò</label>
            <select name="vai_tro" class="form-select" required>
                <?php 
                $roles = [
                    'giam_doc' => 'Giám đốc',
                    'bac_si' => 'Bác sĩ',
                    'nhan_vien' => 'Nhân viên',
                    'duoc_si' => 'Dược sĩ',
                    'benh_nhan' => 'Bệnh nhân',
                    'nguoi_nha' => 'Người nhà'
                ];
                foreach ($roles as $r => $label) {
                    $sel = $r == $user['vai_tro'] ? 'selected' : '';
                    echo "<option value='$r' $sel>$label</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php" class="btn btn-secondary">Hủy</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>