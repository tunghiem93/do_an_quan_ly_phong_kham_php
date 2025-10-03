<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'ThongTinXetNghiemService.php';

$xnService = new ThongTinXetNghiemService($conn);
$id = $_GET['id'] ?? 0;

if ($id) {
    $xnService->deleteThongTinXetNghiem($id);
}

header("Location: index.php");
exit;