<?php
	session_start();
    include_once 'inc/server.php'; 


 
	// if (isset($_GET['deldepo'])) {
	// 	$id = $_GET['deldepo'];
	// 	$eventupdate = true;
	// 	$record = mysqli_query($db, "SELECT * FROM deposits WHERE trx=$trx");

	// 	if (count($record) == 1 ) {
	// 		$n = mysqli_fetch_array($record);
	// 		$amount = $n['amount'];
	// 		$email = $n['email'];
	// 		$status = $n['status'];
			
	// 	}
	// }




if (isset($_GET['id'])) {
	$id = $_GET['id'];
	mysqli_query($db, "DELETE FROM login_history WHERE id=$id");
	$_SESSION['message'] = "Deposit deleted!"; 
	header('location: loginhistory.php');
}

?>