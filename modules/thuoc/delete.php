<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'ThuocService.php';

$thuocService = new ThuocService($conn);
$id = $_GET['id'] ?? 0;

if ($id) {
    $thuocService->deleteThuoc($id);
}

header("Location: index.php");
exit;