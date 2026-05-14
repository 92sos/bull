<?php
	session_start();
    include_once 'inc/server.php'; 


 
	if (isset($_GET['deldepo'])) {
		$id = $_GET['deldepo'];
		$eventupdate = true;
		$record = mysqli_query($db, "SELECT * FROM deposits WHERE trx=$trx");

		if (count($record) == 1 ) {
			$n = mysqli_fetch_array($record);
			$amount = $n['amount'];
			$email = $n['email'];
			$status = $n['status'];
			
		}
	}




if (isset($_GET['trx'])) {

    $id = $_GET['trx'];
	$username = $_GET['username'];
	$amount = $_GET['amount'];

	//$trx = $_GET['trx'];
	//mysqli_query($db, "DELETE FROM deposits WHERE trx=$trx");

    $db->query("UPDATE deposits SET status = 'Declined', codestatus = '3' WHERE trx = '$id'");
		

	$_SESSION['message'] = "Deposit Rejected!"; 
	header('location: depo.php');
}

?>