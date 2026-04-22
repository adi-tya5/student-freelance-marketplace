<?php
require 'config.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = (int)$_GET['id'];

// 🔥 SECURITY: sirf apna gig delete kar sake
$stmt = $pdo->prepare("DELETE FROM gigs WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);

header("Location: dashboard.php");
exit;