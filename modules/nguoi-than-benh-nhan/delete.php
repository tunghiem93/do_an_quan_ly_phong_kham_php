<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'NguoiThanService.php';

$nguoiThanService = new NguoiThanService($conn);
$id = $_GET['id'] ?? 0;

if ($id) {
    $nguoiThanService->deleteNguoiThan($id);
}

header("Location: index.php");
exit;