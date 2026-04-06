<?php
session_start();
unset($_SESSION['remail']);
header("Location: compindex.php");
?>