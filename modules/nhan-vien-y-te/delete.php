<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'NhanVienYTeService.php';

$nvytService = new NhanVienYTeService($conn);
$id = $_GET['id'] ?? 0;

if ($id) {
    $nvytService->deleteNhanVienYTe($id);
}

header("Location: index.php");
exit;