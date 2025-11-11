<?php
require 'config.php';

// Hapus semua data sesi pengguna
session_destroy();

// Arahkan kembali ke halaman login
header('Location: index.php');
exit;
?>
