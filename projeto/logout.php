<?php
session_start();
session_unset();
session_destroy();
$referencia = $_SERVER['HTTP_REFERER'] ?? 'login.php';
header("Location: $referencia");
exit();
?>