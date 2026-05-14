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
	$trx = $_GET['trx'];
	mysqli_query($db, "DELETE FROM tracking WHERE trackingid=$trx");
	mysqli_query($db, "DELETE FROM tracking2 WHERE trackingid=$trx");
	
	mysqli_query($db, "DELETE FROM tracking WHERE id=$trx");
	mysqli_query($db, "DELETE FROM tracking2 WHERE id=$trx");
	 
	   echo "
    <script type='text/javascript'>
    alert('Courier have been deleted successfully');
    </script>"; 

	$_SESSION['message'] = "Deposit deleted!"; 
	header('location: allship.php');
}

?>