<?php 
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

include ('layout/newlogin/User.php');

$user = new User();
$user->loginStatus();
$message = '';

$userDetail = $user->userDetails();

include_once 'layout/server.php';
include_once 'layout/h.php';
     
     
     
     if(empty($userDetail["reason"])) {
            header("Location: step1");
            exit(); // Make sure to exit after redirection
        } 
?>






<?php



?>








  
   
 


<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'PHPMailer/Exception.php';
require_once 'PHPMailer/PHPMailer.php';
require_once 'PHPMailer/SMTP.php';


$errors = array();


if (isset($_POST['tidfile'])) {
   
   






   
// Function to generate a random alphanumeric string of a specified length
function generateRandomString($length) {
    $characters = '01234567890123456789';
    $randomString = '';

    for ($i = 0; $i < $length; $i++) {
        $index = random_int(0, strlen($characters) - 1);
        $randomString .= $characters[$index];
    }

    return $randomString;
}

// Generate a random string of length 34
$tokenx = generateRandomString(18);




   
   $amount=$_POST['amount'];
$tid=$_POST['tid'];
 
    
$msg = "";

  $user_id = $userDetail['id'];
    $username = $userDetail['username'];
		$email = $userDetail['email'];
    $firstname = $userDetail['firstname'];



  // Validate and process the first image
    if (empty($_FILES['blog_image']['name'])) {
        $errors[] = "INV image is required.";
    } else {
        $idfront_original = $_FILES['blog_image']['name'];
        $file_extension = pathinfo($idfront_original, PATHINFO_EXTENSION);
        if (!in_array(strtolower($file_extension), array("jpg", "jpeg", "png"))) {
            $errors[] = "Only JPG and PNG files are allowed for the INV image.";
        } else {
            $idfront = uniqid('idinvdeposit_', true) . '.' . strtolower($file_extension);
            $target = "./depositin5hhgf765File/" . $idfront;
            if (!move_uploaded_file($_FILES['blog_image']['tmp_name'], $target)) {
                $errors[] = "Failed to upload INV image. Please check file settings for your server.";
            }
        }
    }




 // $_SESSION['email'] = mysqli_real_escape_string($db, $_POST['userId']);
  $amount = mysqli_real_escape_string($db, $_POST['amount']);
  $tid = mysqli_real_escape_string($db, $_POST['tid']);
    
  
                  if ($tid == 'USDT-Erc20')
                   $address =  "$usdtwallet";
                    if ($tid == 'ETH') 
                      $address =  "$etherumwallet";
                      if ($tid == 'BTC') 
                         $address = "$bitcoinwallet";

                     if ($tid == 'SOL') 
                         $address = "$solwallet";
                        
                        if ($tid == 'LTC') 
                         $address = "$ltcwallet";
                        
                        if ($tid == 'DOGE') 
                         $address = "$dogewallet";
                        
                        if ($tid == 'TRON') 
                         $address = "$tronwallet";
                       
                        if ($tid == 'USDT-Trc20') 
                         $address = "$usdttrcwallet";

                         if ($tid == 'USDC') 
                         $address = "$usdcwallet";

                         if ($tid == 'XRP') 
                         $address = "$xrpwallet";
	  	

	  	


 
  	$query = "INSERT INTO deposits (username, user_id, address, amount, coin, coin_img, trx, email, ref, ref_email, ref_commission, remark)
  			  VALUES('".$userDetail['username']."', '".$userDetail['id']."', '$address',  '$amount', '$tid', '$tid', '$tokenx', '".$userDetail['email']."', '".$userDetail['ref_by']."', '".$userDetail['provider_id']."', $amount*0.1, '$idfront')";
  	mysqli_query($db, $query);
  
  
  
  	try {
					
					
						$mail = new PHPMailer(true);
					
					


						
            	//Recipients
					$mail->setFrom($email_from, $sitename);
					$mail->addAddress($email, $username);
				//	$mail->addAddress(''.$_ENV['email_from'].'');


					$mail->Subject = "Your Request for Deposit on $sitename!";
					$mail->isHTML(true);
					$mail->Body = "
          $headermail

					Hello $firstname ($username) <hr>

          
          <div>You have place a deposit order. Your deposit details are shown below for your reference . <br></div><div><b><br></b></div>
<div><b>Details of your Deposit :<br></b></div>
<div><br></div>

<div>Amount To Credit : $amount USD</div>
<div>Payment Method : $tid</div>
<div><br></div>
<div>All payments are to be sent to your personal wallet address</div>
<div><br></div>
<div>Feel free to contact us if you have any questions.</div>



		<br><br>
<a href='https://$siteurl'> Https://$siteurl </a>

	

$footermail

						

					";
					$mail->AltBody = "
					 
									To view the message, please use an HTML compatible email viewer.
									
					
					";

					$mail->send();
		
						
$mail->ClearAddresses();

	$mail->setFrom($email_from, 'Support');

$mail->AddAddress('support@'.$siteurl);
$mail->Subject = 'A New Deposit has been requested for, just now';
$mail->Body = "Hello! Support Team of $sitename, 

<br> You have a new request deposit from a  registered member on your website.
<br><br>
Details Below:
<br>
<br> <b>Depositor Username:</b> $username
<br><b>Amount Requested for Deposit:</b> $ $amount

<br> <b>Depositor Email Address:</b> <a href='mailto:$email'>$email</a>
<br> <b>Payment Method  :</b> $tid

<br><br>
To confirmed or approve clients deposit/amount on their dashboard, <a href='https://$siteurl/control/index.php'>click here</a> to go to your admin panel.




					<br><br> 
			<a href='https://$siteurl'> Https://$siteurl </a>";
$mail->Send();

		
					$msg = "The deposit has been saved. It will become active when the administrator checks stats!";
						//$msg = "You have Requested for a Deposit Successfully!!";
				//	header("Location: depo.php");
					$user_id = '';
					$username = '';
					$email = '';
					$amount = '';
				
				} catch (Exception $e) {
					$msg = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
						 //	header("Location: add_money.php");
     
    }
				
	// echo  "Your request has been recieved";
  
}
?>












<?php
$msg = "";
$fname = "";
$lname = "";
$oname = "";

$meansofidentity = "";
$address = "";
$nationality = "";

$enter_id_expiry_date = "";
$identity_card_number = "";

$idfront = "null";
$idback = "null";

$errors = array();


if (isset($_POST['kyc'])) {
    $fname = $userDetail["firstname"];
    $lname = $userDetail["lastname"];
    $email = $userDetail["email"];

    // Validate and process the first image
    if (empty($_FILES['blog_image']['name'])) {
        $errors[] = "Front ID image is required.";
    } else {
        $idfront_original = $_FILES['blog_image']['name'];
        $file_extension = pathinfo($idfront_original, PATHINFO_EXTENSION);
        if (!in_array(strtolower($file_extension), array("jpg", "jpeg", "png"))) {
            $errors[] = "Only JPG and PNG files are allowed for the front ID image.";
        } else {
            $idfront = uniqid('idfront_', true) . '.' . strtolower($file_extension);
            $target = "./K7TYC7392075A/" . $idfront;
            if (!move_uploaded_file($_FILES['blog_image']['tmp_name'], $target)) {
                $errors[] = "Failed to upload front ID image. Please check file settings for your server.";
            }
        }
    }

    // Validate and process the second image
    if (empty($_FILES['blog_image2']['name'])) {
        $errors[] = "Back ID image is required.";
    } else {
        $idback_original = $_FILES['blog_image2']['name'];
        $file_extension2 = pathinfo($idback_original, PATHINFO_EXTENSION);
        if (!in_array(strtolower($file_extension2), array("jpg", "jpeg", "png"))) {
            $errors[] = "Only JPG and PNG files are allowed for the back ID image.";
        } else {
            $idback = uniqid('idback_', true) . '.' . strtolower($file_extension2);
            $targetz = "./K7TYC7392075A/" . $idback;
            if (!move_uploaded_file($_FILES['blog_image2']['tmp_name'], $targetz)) {
                $errors[] = "Failed to upload back ID image. Please check file settings for your server.";
            }
        }
    }

    // If there are no errors, insert into the database
    if (count($errors) == 0) {
        $query = "INSERT INTO kyc (username, firstname, lastname, idfront, idback, email)
                  VALUES('".$userDetail['username']."', '$fname', '$lname', '$idfront', '$idback', '$email')";
        if (mysqli_query($db, $query)) {
            $msg = "Your request for KYC Verification has been received.";
        } else {
            $msg = "Failed to submit your KYC verification request. Please try again later.";
        }
    } else {
        $msg = implode("<br>", $errors);
    }
}
?>



<?php


  

    if (isset($_POST['subscribe'])) {
    include('layout/server.php');
  
  

    $msg = "";


    $user_id = $userDetail['id'];
    $username = $userDetail['username'];
    $email = $userDetail['email'];
    $fundfromdeposit = $userDetail['fundfromdeposit'];


    $user_id = $userDetail['id'];
    $username = $userDetail['username'];
    $email = $userDetail['email'];


    $amount_traded = $db->real_escape_string($_POST['amount_traded']);
    $total_stop_loss = $db->real_escape_string($_POST['total_stop_loss']);
     $feeAmount = $db->real_escape_string($_POST['feeAmount']);
       $channel_name = $db->real_escape_string($_POST['name']);





    $amount_traded = trim($_POST['amount_traded']);

$compounded = $amount_traded + $feeAmount;

    // if ($amount == "")

    $sql = $db->query("SELECT * FROM users WHERE id = '$user_id'");
    if ($fundfromdeposit + 0.00001 <= $amount_traded)


//echo $compounded;


    echo "
    <script type='text/javascript'>
    alert('Sorry, Subscription failed due to insufficient funds on wallet');
    </script>;

    <script type='text/javascript'>

    </script>"; 




			
			
		else {
		    
		    
        $sql = $db->query("SELECT id FROM deposits WHERE id='$email'");
        if ($sql->num_rows > 0) {
        echo  "Forbidden";
        } else {

        $token = '0123456789787833';
        $token = str_shuffle($token);
        $token = substr($token, 0, 10);

        $token = 'CT-'.$token;
        $channel = $_GET['trx'];
        



          $amount_traded = $db->real_escape_string($_POST['amount_traded']);
    $total_stop_loss = $db->real_escape_string($_POST['total_stop_loss']);
     $feeAmount = $db->real_escape_string($_POST['feeAmount']);
       $channel_name = $db->real_escape_string($_POST['Cname']);
        $total_paid = $amount_traded  + $feeAmount;

       

$query = "INSERT INTO copy_trading_log ( user_id, status, voucher, trx, username, email, stoploss, trading_amount, invested_amount, total_paid, channel, channel_name)
        VALUES ( '$user_id', 'Copying', 'No Voucher', '$token', '$username', '$email', '$total_stop_loss', '$amount_traded', '$amount_traded', '$amount_traded', '$channel', '$channel_name');";
     	mysqli_query($db, $query);
  
  
  
   $db->query("UPDATE users SET fundfromdeposit = fundfromdeposit - $amount_traded, total_trading = total_trading + $amount_traded WHERE id = '$user_id'");

//  echo $amount_traded;
//   echo $query . "<br>";

//  die();

//         $db->query("INSERT INTO copy_trading_log ( user_id, status, voucher, trx, username, email, stoploss, trading_amount, invested_amount, total_paid, channel, channel_name)
//         VALUES ( '$user_id', 'Running', 'No Voucher', '$token', '$username', '$email', '$total_stop_loss', '$trading_amount', '$trading_amount', '$total_paid', '$channel', '$channel_name');
//         ");
// echo $query . "<br>";

        //rate = '$roi', depoactivedate = NOW()+INTERVAL $day DAY, nextcollection = NOW()+INTERVAL 1 DAY, activedepostatus = '$day', tsc = '$token'

      




						try {
					
					
						$mail = new PHPMailer(true);
					
					


						
            	//Recipients
				// 	$mail->setFrom('info@'.$siteurl, $sitename);
				// 	$mail->addAddress($email, $username);
				// //	$mail->addAddress('support@igeniusglobaltrade.digital');


					$mail->Subject = "Investment on $sitename!";
					$mail->isHTML(true);
					$mail->Body = "

                       $headermail


					Hello $username, 
		<br>
	You Just Requested for an Investment on our site.
		<br><br>
		<b>Deposit Means:</b> Wallet Payment
		<br>
		<b>Principal Return: </b> Yes.
	    <br>
		<b>Principal Withdraw: </b> Available with 0.00% fee.
	    <br>
	    <br>
		<br><b>Amount Requested for Investment:</b> $ $amount
		<br><b>Plan Selected For:</b> $plan
		  
		<br>
<br><br>
		<br>Contact us immediately, If you did not Request for this Investment.
		
		
		<br><br>
Best Regards
	

									
				  $footermail		

					";
					$mail->AltBody = "
					 
									To view the message, please use an HTML compatible email viewer.
									
					
					";

					$mail->send();
		
						
$mail->ClearAddresses();

	$mail->setFrom($email_from, 'Support');

$mail->AddAddress($email_from);
$mail->Subject = 'Investment has been made, just now';
$mail->Body = "Hello! Support Team of $sitename, 

<br> You have a new request deposit from a  registered member on your website.
<br><br>
Details Below:
<br>
<br> <b>Depositor Username:</b> $username
<br><b>Amount Requested for Deposit:</b> $ $amount
<br><b>Plan Selected For:</b> $plan
<br> <b>Depositor Email Address:</b> <a href='mailto:$email'>$email</a>
<br> <b>Payment Method  :Account Balance

<br><br>
To confirmed or approve clients deposit/amount on their dashboard,  to go to your admin panel.




					<br><br> 
			Best Regards";
$mail->Send();

				 
					$msg = "The deposit has been saved. It will become aative when the administrator checks statistics.!!";
						//$msg = "You have Requested for a Deposit Successfully!!";
				//	header("Location: depo.php");
					$user_id = '';
					$username = '';
					$email = '';
					$amount = '';
				
				} catch (Exception $e) {
					$msg = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
				}
				
				
					    echo "
<script type='text/javascript'>
    alert('Successfully Subscribed to this channel, funds was deducted from your wallet');
</script>"; 
        echo "
<script type='text/javascript'>
    window.location.href = 'trader-detail-overview.php?trx=".$_GET['trx']." ';
</script>"; 
				
				
             	//$msg = "You have been registered Withdraw!xx lllll !";
			 }//	$msg = "You have been registered Withdraw!jj lllll !";
		}
		//	$msg = "You have been registered Withdraw! lllll !";
	}





?>




<?php






	$msg = "";

	$method = '';
	$email = '';
	$wallet = '';
	$amount = '';
    $selectedwallet = '';

			
		

if (isset($_POST['withdrawt'])) {




	
	
	
			$amount = $db->real_escape_string($_POST['amount']);
			$wallet = $db->real_escape_string($_POST['wallet']);
      $method = $db->real_escape_string($_POST['method']);
		//$selectedwallet = $db->real_escape_string($_POST['selectedwallet']);
		

      $user_id = $userDetail['id'];
      $username = $userDetail['username'];
      $email = $userDetail['email'];
       $interest_wallet = $userDetail['interest_wallet'];

      

		$amount = trim($_POST['amount']);
		$wallet = trim($_POST['wallet']);
		$method = trim($_POST['method']);
		
		
		 $sql = $db->query("SELECT * FROM users WHERE id = '$user_id'");
		if ($interest_wallet + 1 <= $amount)
		$msg = "Sorry insufficient funds to withdraw";
		else {
			 $sql = $db->query("SELECT id FROM users WHERE email = '$amount'");
			 $msg =  "Forbidden";
			 if ($sql->num_rows > 0) {
			 	$msg =  "Forbidden";
			 } else {
				
				
// Function to generate a random alphanumeric string of a specified length


// Generate a random string of length 34
$token = generateRandomString(34);



				
				$db->query("INSERT INTO withdrawals ( user_id, amount, email, address, trx, username, coin, coin_img, title)
										VALUES ( '$user_id', '$amount', '$email', '$wallet', '$token', '$username', '$method', '$method', '$selectedwallet');
							
						");
						
						
						  $db->query("UPDATE users  SET interest_wallet = interest_wallet - $amount WHERE id = '$user_id' and interest_wallet >= '$amount'");

				try {
					
					
						$mail = new PHPMailer(true);
					
					


						
            	//Recipients
					$mail->setFrom($email_from, $sitename);
					$mail->addAddress($email, $username);
				//	$mail->addAddress(''.$_ENV['email_from'].'');


					$mail->Subject = "Your Request for Withdrawal https://$siteurl!";
					$mail->isHTML(true);
					$mail->Body = "
					         $headermail

					Hello $username, 
		<br>
		You Just Requested a Withdrawal on our site.
		<br><br>
		
		<br><b>Amount Requested for Withdrawal: </b>$ $amount
	
		<br> <b>Withdrawal Status:</b> Pending. 
		<br> <b>Your Official Mail:</b> $email
		<br> <b>Your Username:</b> $username
		<br><br> 

		You can Login Here to view your Withdrawal History <a href='https://$siteurl/'>Click Here</a> 

		<br><br>Contact us immediately, If you did not Request for this Withdrawal.
		<br><br>
		Note: Keep Your Account Safe.

		<br><br>
       Best Regards, <br>
       $sitename

									
						
         $footermail

					";
					$mail->AltBody = "
					 
									To view the message, please use an HTML compatible email viewer.
									
					
					";

					$mail->send();
					
									
$mail->ClearAddresses();
	$mail->setFrom('support@'.$siteurl, $sitename);
					$mail->addAddress($email_from);
$mail->Subject = 'A Withdrawal Alert has been requested for just now';
$mail->Body = "Hello! Support Team of $sitename, 

<br> You have a new request deposit from a  registered member on your website.
<br><br>
Details Below:
<br>
	<br> <b>User Username:</b> $username
	<br><b>Amount Requested for Withdrawal: </b>$ $amount
		<br><b>User wallet address: </b> $wallet
		<br> <b>User Email:</b><a href='mailto:$email'>$email</a>
	
<br><br>
To confirmed or approve clients amount on their dashboard, <a href='https://$siteurl'>click here</a> to go to your admin panel.


					<br><br> 
				<a href='https://$siteurl'> Https://$siteurl </a>
				";
$mail->Send();

		
		
		   echo "
<script type='text/javascript'>
    alert('You have Successfully requested for a Withdrawal!');
</script>"; 
        echo "
<script type='text/javascript'>
    window.location.href = 'cashflow? ';
</script>"; 



// 			  echo "
// <script type='text/javascript'>
//     alert('You have Successfully requested for a Withdrawal!!');
// </script>";		
				$msg = "You have Successfully requested for a Withdrawal!!";
				//	echo "You have Requested Withdraw Successfully!!";
				//	header("Location: cashflow");
					$user_id = '';
					$username = '';
					$email = '';
					$amount = '';
				
				} catch (Exception $e) {
					$msg = "You have Successfully requested for a Withdrawal!";
					
							
		   echo "
<script type='text/javascript'>
    alert('You have Successfully requested for a Withdrawal!');
</script>"; 
        echo "
<script type='text/javascript'>
    window.location.href = 'cashflow? ';
</script>"; 

				}
       //     $msg = "You have successfully requested for a Withdraw!!";
			 }
		//	 	$msg = "You have successfully requested for a Withdraw!";
		}
		//	$msg = "You have successfully requested for a Withdraw!";
	




}



else {

 
}
    



?>


<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['withdrawth'])) {

    // sanitize inputs
    $amount_raw     = $_POST['amount'] ?? '';
    $wallet         = trim($_POST['wallet'] ?? '');
    $method         = trim($_POST['method'] ?? '');
    $selectedwallet = trim($_POST['selectedwallet'] ?? '');

    // clean amount
    $amount = filter_var($amount_raw, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $amount = floatval($amount);

    $allowedWallets = ['roi', 'bonus', 'capital'];

    if ($amount <= 0) {
        $msg = "Invalid withdrawal amount.";
    } elseif (!in_array($selectedwallet, $allowedWallets, true)) {
        $msg = "Invalid wallet selection.";
    } elseif (empty($wallet)) {
        $msg = "Please provide a wallet address.";
    } else {

        $user_id = (int)$userDetail['id'];
        $username = $db->real_escape_string($userDetail['username']);
        $email = $db->real_escape_string($userDetail['email']);

        // detect selected wallet balance
        if ($selectedwallet === 'roi') {
            $balance = floatval($userDetail['current_trading']);
        } elseif ($selectedwallet === 'bonus') {
            $balance = floatval($userDetail['refbal']);
        } elseif ($selectedwallet === 'capital') {
            $balance = floatval($userDetail['fundfromdeposit']);
        }

        if ($balance < $amount) {
            $msg = "Sorry, insufficient funds to withdraw.";
        } else {

            // generate secure random token
            function generateRandomString($length = 34) {
                $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
                $max = strlen($characters) - 1;
                $str = '';
                for ($i = 0; $i < $length; $i++) {
                    $str .= $characters[random_int(0, $max)];
                }
                return $str;
            }
            $token = generateRandomString(34);

            try {
                $db->begin_transaction(MYSQLI_TRANS_START_READ_WRITE);

                // Insert withdrawal record
                $ins = $db->prepare("INSERT INTO withdrawals (user_id, amount, email, address, trx, username, coin, coin_img, title)
                                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $ins->bind_param(
                    'idsssssss',
                    $user_id,
                    $amount,
                    $email,
                    $wallet,
                    $token,
                    $username,
                    $method,
                    $method,
                    $selectedwallet
                );

                if (!$ins->execute()) {
                    throw new Exception('Failed to insert withdrawal: ' . $ins->error);
                }
                $ins->close();


                // Wallet deduction
                if ($selectedwallet === 'roi') {
                    $upd = $db->prepare("UPDATE users 
                                         SET current_trading = current_trading - ? 
                                         WHERE id = ? AND current_trading >= ?");
                } elseif ($selectedwallet === 'bonus') {
                    $upd = $db->prepare("UPDATE users 
                                         SET refbal = refbal - ? 
                                         WHERE id = ? AND refbal >= ?");
                } else { // capital
                    $upd = $db->prepare("UPDATE users 
                                         SET fundfromdeposit = fundfromdeposit - ? 
                                         WHERE id = ? AND fundfromdeposit >= ?");
                }

                $upd->bind_param('did', $amount, $user_id, $amount);

                if (!$upd->execute()) {
                    throw new Exception('Failed to update user wallet: ' . $upd->error);
                }

                // check if balance was enough at update time
                if ($upd->affected_rows === 0) {
                    $db->rollback();
                    $msg = "Withdrawal failed: insufficient balance or concurrent update.";
                    
                    echo "<script>alert('$msg');</script>";
                    echo "<script>window.location.href='cashflow?';</script>";
                    exit;
                }

                $upd->close();
                $db->commit();


                // Send Emails
                try {
                    $mail = new PHPMailer(true);

                    // User Email
                    $mail->setFrom($email_from, $sitename);
                    $mail->addAddress($email, $username);
                    $mail->Subject = "Your Request for Withdrawal - https://{$siteurl}";
                    $mail->isHTML(true);
                    $mail->Body = "
                        {$headermail}
                        Hello {$username},<br><br>
                        You requested a withdrawal.<br><br>
                        <b>Amount:</b> $ {$amount}<br>
                        <b>Status:</b> Pending<br>
                        <b>Email:</b> {$email}<br>
                        <b>Username:</b> {$username}<br><br>
                        Login: <a href='https://{$siteurl}/'>Click Here</a><br><br>
                        If you didn't request this, contact support.<br><br>
                        Best regards,<br>{$sitename}
                        {$footermail}
                    ";
                    $mail->send();
                    $mail->clearAddresses();

                    // Admin Email
                    $mail->setFrom($email_from, $sitename);
                    $mail->addAddress($email_from);
                    $mail->Subject = "Withdrawal Alert";
                    $mail->isHTML(true);
                    $mail->Body = "
                        Admin,<br><br>
                        A user has requested a withdrawal.<br><br>
                        <b>Username:</b> {$username}<br>
                        <b>Amount:</b> $ {$amount}<br>
                        <b>Wallet Address:</b> {$wallet}<br>
                        <b>Email:</b> <a href='mailto:{$email}'>{$email}</a><br><br>
                        Admin Panel: <a href='https://{$siteurl}/'>Login</a>
                    ";
                    $mail->send();

                } catch (Exception $mailEx) {
                    error_log('Mail error: ' . $mailEx->getMessage());
                }

                echo "<script>alert('You have Successfully requested for a Withdrawal!');</script>";
                echo "<script>window.location.href='cashflow?';</script>";
                exit;

            } catch (Exception $e) {
                error_log('Withdrawal error: ' . $e->getMessage());

                echo "<script>alert('An error occurred processing your withdrawal.');</script>";
                echo "<script>window.location.href='cashflow?';</script>";
                exit;
            }
        }
    }

    if (!empty($msg)) {
        $_SESSION['flash_error'] = $msg;
    }

}

?>


<!DOCTYPE html>
<html style="--vh: 9.36px">

<head data-meta-tags="" data-assets-version="v651.677.5" class="ng-scope">
    <!-- START META -->
    <title> <?php echo $sitename; ?> Capital - Dashboard </title>
   
    <?php include_once 'style.php'; ?>


    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width,minimum-scale=1.0,maximum-scale=1.0,user-scalable=no, minimal-ui" />
    <meta name="msapplication-tap-highlight" content="no" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta property="fb:admins" content="100000137838591" />
    <meta property="fb:app_id" content="166209726726710" />
    <meta property="og:site_name" content="<?php echo $sitename; ?>" />
    <meta property="og:type" content="website" />
    <meta property="article:publisher" content="/www.facebook.com/etoro" />
    <meta name="twitter:site" content="@etoro" />
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:app:name:iphone" content="<?php echo $sitename; ?> OpenBook" />
    <meta name="twitter:app:id:iphone" content="674984916" />
    <meta name="twitter:app:name:ipad" content="<?php echo $sitename; ?> OpenBook" />
    <meta name="twitter:app:id:ipad" content="674984916" />
    <meta name="twitter:app:name:googleplay" content="<?php echo $sitename; ?> OpenBook" />
    <meta name="twitter:app:id:googleplay" content="com.etoro.openbook" />
    <link rel="preconnect" href="./assets/cdn.etorostatic.com" crossorigin="" />
    <link rel="preconnect" href="./assets/api.etorostatic.com" crossorigin="" />
    <link rel="preconnect" href="./assets/etoro-cdn.etorostatic.com" crossorigin="" />
    <link rel="preload" href="./assets/etoro-cdn.etorostatic.com/web-client/img/preloader.png" as="image" />
    <link rel="publisher" href="./assets/plus.google.com/+etoro" />
    <link rel="apple-touch-icon-precomposed" sizes="57x57"
        href="./assets/logo.png" />
    <link rel="apple-touch-icon-precomposed" sizes="114x114"
        href="./assets/logo.png" />
    <link rel="apple-touch-icon-precomposed" sizes="72x72"
        href="./assets/logo.png" />
    <link rel="apple-touch-icon-precomposed" sizes="144x144"
        href="./assets/logo.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="./assets/logo.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="./assets/logo.png" />
    <link rel="manifest" href="./assets/app/manifests/add-to-hp.json" />
    <link rel="stylesheet" href="./assets/cdn.etorostatic.com/statics/styles.af81bf75fadcb154.css" />

    <script type="text/javascript" async="" id="_intercom_npm_loader" src="./assets/widget.intercom.io/widget/x8o64ufr">
    </script>

   

</head>

<body onload="setTimeout(function() {window.scrollTo(0, 1)}, 100)" class="ng-scope ltr-direction">
    <div class="isp-2" style="display: none">
        <div class="e-loader-ph"></div>
    </div>
    <script type="text/javascript" async="" src="./assets/lenax.etoro.com/libs/mixpanel-2-latest.min.js"></script>
    <link rel="stylesheet" href="./assets/cdn.etorostatic.com/v651.677.5/css_files.css?p[]=styles/style.css" media="all"
        onload="this.media='all'" />
    <link rel="stylesheet" href="./assets/cdn.etorostatic.com/v651.722.1/css_files.css?p[]=styles/style.css" media="all"
        onload="this.media='all'" />
    <script src="./assets/cdn.etorostatic.com/statics/web-loader.a6ce65a02667e1e91d69.js" defer="" fetchpriority="high"
        crossorigin="anonymous"></script>
    <script src="./assets/cdn.etorostatic.com/statics/legacy-bundle.2dc9ea8c01784e418252.js" defer=""
        fetchpriority="high" crossorigin="anonymous"></script>
    <script
        src="./assets/cdn.etorostatic.com/v651.677.5/js_require.js?r[]=infrastruct/libs/requirejs/etoro-require&amp;r[]=amd-config&amp;r[]=apps/etoroApp"
        defer="" fetchpriority="high" crossorigin="anonymous"></script>
    <script
        src="./assets/api.etorostatic.com/sapi/app-data/web-client-locales/en-gb.js?cv=2af70545caa4b0e682374ff55608e7d3_2318fd3ec88e7bb4b6fd26b4b02bf7ca"
        defer="" fetchpriority="high" crossorigin="anonymous"></script>
    <script src="./assets/cdn.etorostatic.com/v651.677.5/js_files.js?m[]=tools/browser-support" defer="" fetchpriority="low"
        crossorigin="anonymous"></script>
    <script src="./assets/cdn.etorostatic.com/statics/runtime.d41b03c71cc3e052.js" defer="" fetchpriority="high"
        crossorigin="anonymous"></script>
    <script src="./assets/cdn.etorostatic.com/statics/polyfills.10efbb8785383a3e.js" defer="" fetchpriority="high"
        crossorigin="anonymous"></script>
    <script src="./assets/cdn.etorostatic.com/statics/main.519798e3e0d89c53.js" defer="" fetchpriority="high"
        crossorigin="anonymous"></script>
    <script type="text/javascript" charset="utf-8" async="" crossorigin="anonymous" data-requirecontext="etoro"
        data-requiremodule="highcharts"
        src="./assets/cdn.etorostatic.com/v651.722.1/js_files.js?p[]=/infrastruct/libs/highcharts/highcharts.js"></script>

    <app-root _nghost-ng-c2907778674="" ng-version="16.2.12">
        <et-layout-main _ngcontent-ng-c2907778674="" _nghost-ng-c1272297247="" class="main ng-star-inserted">
            <!---->
            <div _ngcontent-ng-c1272297247="" class="ng-tns-c1272297247-0 container-level1">
                <div _ngcontent-ng-c1272297247="" class="layout-pushdown-banner ng-tns-c1272297247-0 ng-star-inserted">
                </div>
                <!---->
                <div _ngcontent-ng-c1272297247=""
                    class="ng-tns-c1272297247-0 container-level2 layout-sidenav-expanded layout-sidenav-closed layout-header-sticky">
                    <?php require 'sidebar.php'; ?>
                    <!---->
                    <div _ngcontent-ng-c1272297247="" class="ng-tns-c1272297247-0 container-level3">
                        <!-- <div _ngcontent-ng-c1272297247=""
                            class="container-overlay ng-tns-c1272297247-0 ng-star-inserted"></div> -->
                        <!---->

                        <?php require 'header.php'; ?>
                        <!---->
                        <!---->
                        <div _ngcontent-ng-c1272297247="" class="ng-tns-c1272297247-0 page-content">
                            <div _ngcontent-ng-c1272297247="" role="main" class="ng-tns-c1272297247-0 layout-main-view">
                                <!---->
                                <et-layout-content-loader _ngcontent-ng-c1272297247=""
                                    class="ng-tns-c1272297247-0 ng-tns-c1294407219-1 ng-star-inserted"
                                    _nghost-ng-c1294407219="">
                                    <!---->
                                </et-layout-content-loader>
                                <ui-layout _ngcontent-ng-c2907778674="" class="ng-tns-c1272297247-0">
                                    <!-- ngIf: true -->
                                    <!-- ngView: -->
                                    <ng-view ng-if="true" class="ng-scope">


                                        <!-- Other Part should come after -->