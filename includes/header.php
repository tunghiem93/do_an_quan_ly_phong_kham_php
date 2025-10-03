<?php
// (Tùy chọn) giả lập tên người dùng đăng nhập
// Thực tế sau này bạn sẽ lấy từ session khi đăng nhập
$userName = "Admin Phòng Khám";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>🏥 Quản Lý Phòng Khám</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="/vendor/bootstrap/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="/vendor/fontawesome/css/all.min.css">

    <!-- CSS riêng -->
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container-fluid">
    <!-- Logo thương hiệu -->
    <a class="navbar-brand fw-bold d-flex align-items-center" href="/index.php">
      <i class="fa-solid fa-hospital me-2"></i> Phòng Khám An Tâm
    </a>

    <!-- Nút toggle khi thu nhỏ màn hình -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu chính -->
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link" href="/index.php">
            <i class="fa-solid fa-house"></i> Trang chủ
          </a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="bacSiDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-user me-1"></i> Tài khoản
          </a>
          <ul class="dropdown-menu" aria-labelledby="bacSiDropdown">            
            <li>
              <a class="dropdown-item" href="/modules/nhan-vien-y-te/index.php">
                <i class="fa-solid fa-user-nurse me-2"></i> Nhân viên
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="/modules/bac-si/index.php">
                <i class="fa-solid fa-user-doctor me-2"></i> bác sĩ
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/modules/khoa/index.php">
            <i class="fa-solid fa-building"></i> Khoa
          </a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="benhNhanDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-user-injured me-1"></i> Bệnh nhân
          </a>
          <ul class="dropdown-menu" aria-labelledby="benhNhanDropdown">
            <li>
              <a class="dropdown-item" href="/modules/benh-nhan/index.php">
                <i class="fa-solid fa-users me-2"></i> Bệnh nhân
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="/modules/ho-so-benh-an/index.php">
                <i class="fa-solid fa-file-medical me-2"></i> Hồ sơ bệnh án
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="/modules/tien-trinh-dieu-tri/index.php">
                <i class="fa-solid fa-file-medical me-2"></i> Tiến trình điều trị
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="/modules/thong-tin-xet-nghiem/index.php">
                <i class="fa-solid fa-vials me-2"></i> Thông tin xét nghiệm
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="/modules/nguoi-than-benh-nhan/index.php">
                <i class="fa-solid fa-people-roof me-2"></i> Người thân
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/modules/lich-hen/index.php">
            <i class="fa-solid fa-calendar-check"></i> Lịch hẹn
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/modules/thuoc/index.php">
            <i class="fa-solid fa-pills"></i> Thuốc
          </a>
      </ul>

      <!-- Dropdown người dùng -->
      <ul class="navbar-nav ms-auto">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
            <i class="fa-solid fa-user-circle me-1"></i>
            <?= htmlspecialchars($userName) ?>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li>
              <a class="dropdown-item" href="/profile.php">
                <i class="fa-solid fa-id-card"></i> Hồ sơ cá nhân
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="/settings.php">
                <i class="fa-solid fa-gear"></i> Cài đặt
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item text-danger" href="/logout.php">
                <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
              </a>
            </li>
          </ul>
        </li>
      </ul>

    </div>
  </div>
</nav>

<div class="container mt-4">