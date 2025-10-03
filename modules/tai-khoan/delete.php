<?php
session_start();
require_once __DIR__ . '/userService.php';

$id = $_GET['id'] ?? 0;
$userService = new UserService($conn);
$userService->deleteUser($id);

header("Location: index.php");
exit;
