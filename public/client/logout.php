<?php
require_once '../../config/config.php';
require_once '../../includes/auth.php';

startClientSession();
session_unset();
session_destroy();
header('Location: ' . SITE_URL . '/public/client/login.php?msg=logged_out');
exit;
