<?php
session_start();
require_once __DIR__ . '/userService.php';

$userService = new UserService($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($userService->createUser($_POST)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Không thể tạo tài khoản. Kiểm tra dữ liệu.";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2>+ Thêm tài khoản</h2>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Tên đăng nhập</label>
            <input type="text" name="ten_dang_nhap" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mật khẩu</label>
            <input type="password" name="mat_khau" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Họ và tên</label>
            <input type="text" name="ho_va_ten" class="form-control">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="mb-3">
            <label>Số điện thoại</label>
            <input type="text" name="so_dien_thoai" class="form-control">
        </div>
        <div class="mb-3">
            <label>Ngày sinh</label>
            <input type="date" name="ngay_sinh" class="form-control">
        </div>
        <div class="mb-3">
            <label>Giới tính</label>
            <select name="gioi_tinh" class="form-select">
                <option value="nam">Nam</option>
                <option value="nu">Nữ</option>
                <option value="khac">Khác</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Địa chỉ</label>
            <input type="text" name="dia_chi" class="form-control">
        </div>
        <div class="mb-3">
            <label>Vai trò</label>
            <select name="vai_tro" class="form-select" required>
                <option value="giam_doc">Giám đốc</option>
                <option value="bac_si">Bác sĩ</option>
                <option value="nhan_vien">Nhân viên</option>
                <option value="duoc_si">Dược sĩ</option>
                <option value="benh_nhan">Bệnh nhân</option>
                <option value="nguoi_nha">Người nhà</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>