<?php
session_start();
unset($_SESSION["email"]);
unset($_SESSION["error"]);
unset($_SESSION["name"]);
header("location:register.php");
exit;
?>