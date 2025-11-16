<?php
session_start();
require_once __DIR__ . '/../../src/Auth.php';
require_once __DIR__ . '/../../src/DB.php';

if (!Auth::checkAdmin()) {
    header("Location: /web_sewa_kost/login.php");
    exit;
}

$pdo = DB::getConnection();
$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM boarding_houses WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php");
exit;
