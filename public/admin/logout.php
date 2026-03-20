<?php
require_once '../../config/config.php';
require_once '../../includes/db.php';
require_once '../../includes/auth.php';

startAdminSession();

if (!empty($_SESSION['user_id'])) {
    try {
        $db = getDB();
        $db->prepare("INSERT INTO audit_log (user_id,action,description,ip_address) VALUES (?,?,?,?)")
           ->execute([$_SESSION['user_id'],'admin_logout','Admin logged out',$_SERVER['REMOTE_ADDR']??'']);
    } catch(Exception $e){}
}
session_unset();
session_destroy();
header('Location: ' . SITE_URL . '/public/admin/login.php?msg=logged_out');
exit;
