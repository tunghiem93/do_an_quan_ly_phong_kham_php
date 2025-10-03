<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'LichHenKhamService.php';

$lhkService = new LichHenKhamService($conn);
$id = $_GET['id'] ?? 0;

if ($id) {
    $lhkService->deleteLichHenKham($id);
}

header("Location: index.php");
exit;