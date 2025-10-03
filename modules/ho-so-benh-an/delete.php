<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'HoSoBenhAnService.php';

$hsbaService = new HoSoBenhAnService($conn);
$id = $_GET['id'] ?? 0;

if ($id) {
    $hsbaService->deleteHoSoBenhAn($id);
}

header("Location: index.php");
exit;