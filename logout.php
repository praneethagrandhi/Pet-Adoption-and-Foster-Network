<?php
require_once 'conn.php';
session_destroy();
header("Location: home.php");
exit;
?>
