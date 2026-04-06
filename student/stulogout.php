<?php
session_start();
unset($_SESSION['sapid']);
header("Location: stuindex.php");
?>