<?php require 'config.php';
header('Location: '.(empty($_SESSION['uid'])?'login.php':($_SESSION['role']==='admin'?'dashboard.php':'dtr.php')));
