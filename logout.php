<?php
session_start();
session_destroy();

setcookie('email_usuario', '', time() - 3600, '/');

header('Location: index.php');
exit;
