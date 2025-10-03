<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'TienTrinhDieuTriService.php';

$ttdtService = new TienTrinhDieuTriService($conn);
$id = $_GET['id'] ?? 0;

if ($id) {
    $ttdtService->deleteTienTrinhDieuTri($id);
}

header("Location: index.php");
exit;