<?php
require_once __DIR__ . '/../../config/config.php';
require_once 'BacSiService.php';

$bacSiService = new BacSiService($conn);
$id = $_GET['id'] ?? 0;

if ($id) {
    $bacSiService->deleteBacSi($id);
}

header("Location: index.php");
exit;