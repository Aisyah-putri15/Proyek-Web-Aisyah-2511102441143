<?php
require 'config/koneksi.php';
pindah(empty($_SESSION['user']) ? 'auth/login.php' : 'pages/dashboard.php');
