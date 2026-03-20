<?php
// Run this file ONCE to get your admin password hash
// Open: http://localhost/spfmc/generate_hash.php

$password = 'Admin@SPFMC2024';
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

echo '<div style="font-family:monospace;padding:40px;background:#0D1B2A;color:#C9A84C;font-size:16px;">';
echo '<h2 style="color:white;">Password Hash Generator</h2>';
echo '<p>Password: <strong>' . $password . '</strong></p>';
echo '<p>Hash:</p>';
echo '<textarea style="width:100%;height:80px;background:#162030;color:#C9A84C;border:1px solid #C9A84C;padding:10px;font-size:13px;">' . $hash . '</textarea>';
echo '<br><br>';
echo '<p style="color:#2D9E6B;">Copy the hash above and use it in setup_admin.sql</p>';
echo '</div>';
