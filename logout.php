<?php
require 'config.php';
session_destroy();
setFlash('success', 'Logged out successfully');
header('Location: index.php');
exit;
?>

