<?php
	session_start();
    include_once 'inc/server.php'; 


 
	if (isset($_GET['id'])) {
		$id = $_GET['id'];
		$eventupdate = true;
		$record = mysqli_query($db, "SELECT * FROM users WHERE id=$id");

		if (count($record) == 1 ) {
			$n = mysqli_fetch_array($record);
		//	$amount = $n['amount'];
			$email = $n['email'];
			$status = $n['status'];
			
		}
	}




if (isset($_GET['id'])) {
	$id = $_GET['id'];
	mysqli_query($db, "DELETE FROM users WHERE id='$id' AND status != 'BOSS' ");
	$_SESSION['message'] = "USER HAVE BEEN DELETED"; 
	header('location: allusers.php');
}

?>