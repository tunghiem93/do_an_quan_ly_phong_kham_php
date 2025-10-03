<?php
session_start();
require_once __DIR__ . '/userService.php';

// Bảo vệ trang: chỉ cho người đăng nhập vào
// if (!isset($_SESSION['user_id'])) {
//     header("Location: /login.php");
//     exit;
// }

$userService = new UserService($conn);
$users = $userService->getAllUsers();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>👤 Quản lý người dùng</h2>
        <a href="add.php" class="btn btn-success">
            <i class="fa-solid fa-user-plus me-1"></i> Thêm tài khoản
        </a>
    </div>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Tên đăng nhập</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Điện thoại</th>
                <th>Vai trò</th>
                <th>Ngày tạo</th>
                <th width="150">Hành động</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($users)): ?>
            <?php foreach ($users as $row): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['ten_dang_nhap']) ?></td>
                    <td><?= htmlspecialchars($row['ho_va_ten']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['so_dien_thoai']) ?></td>
                    <td><span class="badge bg-primary"><?= htmlspecialchars($row['vai_tro']) ?></span></td>
                    <td><?= $row['ngay_tao'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa tài khoản này?')">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="8" class="text-center">Chưa có tài khoản nào.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>