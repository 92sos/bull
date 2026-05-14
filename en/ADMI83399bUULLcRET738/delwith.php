<?php
	session_start();
    include_once 'inc/server.php'; 

if (isset($_GET['trx'])) {
	$id = $_GET['trx'];
	$username = $_GET['username'];
	$amount = $_GET['amount'];
	$selectedwallet  = $_GET['selectedwallet'];
	
	//mysqli_query($db, "DELETE FROM withdrawals WHERE trx=$id");
	
		if ($selectedwallet == "Balance") {
		    
		    
		    
		$db->query("UPDATE withdrawals SET status = 'Declined' WHERE trx = '$id'");
		
			$db->query("UPDATE users SET interest_wallet = interest_wallet + $amount  WHERE username = '$username'");
		//	die();
	$_SESSION['message'] = "Withdrawal deleted!"; 
	header('location: with.php');
	
		}
	
	
	 
else if  ($selectedwallet == "ROI") {
    
    	$db->query("UPDATE withdrawals SET status = 'Declined' WHERE trx = '$id'");
		
			$db->query("UPDATE users SET fundfromdeposit = fundfromdeposit + $amount WHERE username = '$username'");
		//	die();
	$_SESSION['message'] = "Withdrawal deleted!"; 
	header('location: with.php');
	
    
}




	 
else  {
    
    	$db->query("UPDATE withdrawals SET status = 'Declined' WHERE trx = '$id'");
		
			$db->query("UPDATE users SET interest_wallet = interest_wallet + $amount WHERE username = '$username'");
		//	die();
	$_SESSION['message'] = "Withdrawal deleted!"; 
	header('location: with.php');
	
    
}


    
}

?>