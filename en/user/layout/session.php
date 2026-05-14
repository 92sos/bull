<?php 
include ('layout/newlogin/User.php');

$user = new User();
$user->loginStatus();
$message = '';

$userDetail = $user->userDetails();


       
?>