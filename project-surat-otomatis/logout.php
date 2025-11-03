<?php
// logout.php
require_once __DIR__ . '/auth.php';

logoutUser();

$_SESSION['message'] = 'Anda telah berhasil keluar.';
$_SESSION['message_type'] = 'success';

header('Location: login.php');
exit;

