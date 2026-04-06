<?php
session_start();
unset($_SESSION['ademail']);
header("Location: adindex.php");
?>