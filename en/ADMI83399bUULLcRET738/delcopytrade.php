<?php
	session_start();
    include_once 'inc/server.php'; 





if (isset($_GET['id'])) {
	$id = $_GET['id'];
	mysqli_query($db, "DELETE FROM copy_traders WHERE id=$id");
	$_SESSION['message'] = "Deposit deleted!"; 
	header('location: list_copy_traders.php');
}

?>