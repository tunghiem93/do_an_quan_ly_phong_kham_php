<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'BenhNhanService.php';

$benhNhanService = new BenhNhanService($conn);
$id = $_GET['id'] ?? 0;

if ($id) {
    $benhNhanService->deleteBenhNhan($id);
}

header("Location: index.php");
exit;