<?php
session_start();
unset($userDetail['id']);
unset($userDetail['username']);
unset($userDetail['email']);
header("Location:login.php");
?>