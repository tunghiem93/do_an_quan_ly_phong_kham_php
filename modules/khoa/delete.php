<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'KhoaService.php';

$khoaService = new KhoaService($conn);
$id = $_GET['id'] ?? 0;

if ($id) {
    $khoaService->deleteKhoa($id);
}

header("Location: index.php");
exit;