<?php
// session_start();

// Nếu chưa đăng nhập thì quay về trang login
// if (!isset($_SESSION['user_id'])) {
//     header('Location: login.php');
//     exit;
// }
include __DIR__ . '/includes/header.php';
?>
<!-- Nội dung chính -->
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12 text-center">
            <h1 class="mb-3">Chào mừng đến với Phòng Khám Tư Nhân</h1>
            <p class="lead">
                Hệ thống quản lý thông tin phòng khám — giúp quản lý bệnh nhân, bác sĩ, lịch hẹn và hơn thế nữa.
            </p>
            <a href="/login.php" class="btn btn-primary btn-lg mt-3">
                <i class="fa-solid fa-right-to-bracket me-2"></i> Đăng nhập hệ thống
            </a>
        </div>
    </div>

    <!-- Ví dụ thêm một số ô giới thiệu -->
    <div class="row mt-5">
        <div class="col-md-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fa-solid fa-user-doctor fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Đội ngũ bác sĩ</h5>
                    <p class="card-text">Chuyên môn cao, tận tâm chăm sóc sức khỏe của bạn.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mt-3 mt-md-0">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fa-solid fa-calendar-check fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Đặt lịch hẹn</h5>
                    <p class="card-text">Quản lý lịch khám, tái khám nhanh chóng & dễ dàng.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mt-3 mt-md-0">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fa-solid fa-file-medical fa-3x text-danger mb-3"></i>
                    <h5 class="card-title">Hồ sơ bệnh án</h5>
                    <p class="card-text">Lưu trữ đầy đủ thông tin khám chữa bệnh của bệnh nhân.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include __DIR__ . '/includes/footer.php';
?>