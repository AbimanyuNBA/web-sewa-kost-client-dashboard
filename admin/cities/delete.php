<?php
require_once __DIR__ . '/../../src/DB.php';
require_once __DIR__ . '/../../src/Auth.php';
if(!Auth::checkAdmin()) { header('Location: ../login.php'); exit; }

$pdo = DB::getConnection();
$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM cities WHERE id=?");
    $stmt->execute([$id]);
}
header("Location: list.php");
exit;
