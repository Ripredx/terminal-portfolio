<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

// Session'ı temizle
session_start();
session_destroy();

// Login sayfasına yönlendir
redirect('login.php');
?>
