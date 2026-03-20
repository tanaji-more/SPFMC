<?php
require_once '../includes/auth.php';

$protocol  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host      = $_SERVER['HTTP_HOST'];
$script    = dirname($_SERVER['SCRIPT_NAME']);
$parts     = explode('/', trim($script, '/'));
$baseParts = [];
foreach ($parts as $p) { $baseParts[] = $p; if ($p === 'spfmc') break; }
$base = $protocol . '://' . $host . '/' . implode('/', $baseParts);

logoutUser();
header('Location: ' . $base . '/public/client/login.php?msg=logged_out');
exit;
