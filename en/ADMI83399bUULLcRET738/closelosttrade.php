<?php
	session_start();
    include_once 'inc/server.php'; 

if (isset($_GET['id'])) {
	$id = $_GET['id'];
	$username = $_GET['username'];
	$amount = $_GET['amount'];
	
	//mysqli_query($db, "DELETE FROM withdrawals WHERE trx=$id");
	

		    
		    
		    
		$db->query("UPDATE tradelogcl SET trade_status = 'Lost' WHERE id = '$id'");
		
			$db->query("UPDATE users SET interest_wallet = interest_wallet - $amount, current_trading = current_trading - $amount   WHERE username = '$username'");
		//	die();
	$_SESSION['message'] = "Done!"; 
	header('location: copytradinglog.php');
	
		
	
    
}




    

?>