
<?php 
include( 'inc/head.php');


$trx=$_GET['trx'];


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'PHPMailer/Exception.php';
require_once 'PHPMailer/PHPMailer.php';
require_once 'PHPMailer/SMTP.php';







$sql="SELECT * FROM deposits WHERE trx='$trx'";
$query=mysqli_query($user->db, $sql);
$row = mysqli_fetch_array($query);
 








if(isset($_REQUEST[ 'activedepo'])) 
{ 
    // extract($_REQUEST); 
    // $result=$user->deposit($id, $user_id, $username, $plan_id, $amount, $status, $trx, $updated_at);
  
  
  
  

$amount = '';
$user_id = '';




		$amount = $db->real_escape_string($_POST['amount']);
		$user_id = $db->real_escape_string($_POST['user_id']);
		
			$email = $db->real_escape_string($_POST['email']);
				$username = $db->real_escape_string($_POST['username']);
  
  
  $ref = $db->real_escape_string($_POST['ref']);
  $ref_email = $db->real_escape_string($_POST['ref_email']);
  $ref_commission = $db->real_escape_string($_POST['ref_commission']);
				
           

		
		$amount = trim($_POST['amount']);
		 $user_id = trim($_POST['user_id']);
  
  
  
  
  $ref = trim($_POST['ref']);
  $ref_email = trim($_POST['ref_email']);
  $ref_commission = trim($_POST['ref_commission']);
		
		   $ref_commission_cal = $ref_commission/100;
  $recieving_ref_amount = $ref_commission_cal*$amount;
    
 $db->query("UPDATE users  SET fundfromdeposit = fundfromdeposit + $amount, deposit_wallet = deposit_wallet + $amount WHERE id = '$user_id'");
 
 
   $db->query("UPDATE deposits  SET status = 'CONFIRMED', codestatus = '1' WHERE trx = '$trx'");

  ////////////////////////////////
  
    $db->query("UPDATE users  SET refbal = refbal + $recieving_ref_amount, interest_wallet = interest_wallet + $recieving_ref_amount WHERE username = '$ref'");
 
  $db->query("INSERT INTO transactions (  amount, username, email, from_downline, downline_deposit_amount)
										VALUES (  '$recieving_ref_amount', '$ref', '$ref_email', '$username', '$amount');
							
						");
  
  
    
    try {
					
					
        $mail = new PHPMailer(true);
    
    


        
//Recipients
    $mail->setFrom($email_from, $sitename);
    $mail->addAddress($email, $username);
   // $mail->addAddress($email_from);


    $mail->Subject = 'Your Request for Deposit from $sitename ';
    $mail->isHTML(true);
    $mail->Body = "

    $headermail

    Hello $username, 
<br>
Your Request for Deposit on your $sitename wallet site has been Successfully added to your wallet account.
<br><br>
$ $amount has been successfully added to your $sitename wallet account.


<br><b>Amount Requested for Deposit: $</b> $amount
<br> <b>Your Official Mail:</b> $email
<br> <b>Your Username:</b> $username

<br> <b>Your Deposit Status have Approved</b>
<br><br> 

You can Login Here to view your Deposit Histories <a href='https://$siteurl'>Click Here</a> 

<br><br>This message was brought to you by the adminstrators of $sitename
<br><br>
Note: Keep Your Account Safe.

<br><br>
Best Regard,
<br>
 $sitename <br>
  ($siteurl)

                    
        
$footermail

    ";
    $mail->AltBody = "
     
                    To view the message, please use an HTML compatible email viewer.
                    
    
    ";

    $mail->send();
    
    $mail->ClearAddresses();

	$mail->setFrom($email_from, $sitename);
$mail->AddAddress($email_from);
$mail->AddAddress('info@'.$siteurl);
$mail->Subject = 'You have successfully approved deposit on a user active deposit';
$mail->Body = "Hello! Support Team of $sitename, 

<br> You have Successfully Approved A deposit on a user active deposit on your website.
<br><br>
Details Below:
<br>
<br> <b>Depositor Username:</b> $username
<br><b>Amount approved for Deposit:</b> $ $amount

<br> <b>Approved Depositor Email Address:</b> <a href='mailto:$email'>$email</a>

<br><br>
To confirmed clients deposit status on their dashboard, <a href='https://$siteurl/'>click here</a> to go to your admin panel.




					<br><br> 
			<a href='https://$siteurl'> Https://$siteurl </a>";
$mail->Send();


    
    $bitcoin = '';
    $username = '';
    $email = '';
    $amount = '';

} catch (Exception $e) {
    $msg = "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}


    if($email != '')
    { 
        echo "
<script type='text/javascript'>
    alert('You added money to user account deposit Successfully');
</script>"; 
        echo "
<script type='text/javascript'>
    window.location.href = 'depolog.php';
</script>"; 
    } 
    else 
    {
        echo "
<script type='text/javascript'>
    alert('You added money to user account deposit Successfully');
</script>"; 
        echo "
<script type='text/javascript'>
    window.location.href = 'depolog.php';
</script>"; 
    }
   
} 

?>



        <!-- [ Main Content ] start -->
        <div class="app-content">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <!-- [ breadcrumb ] start -->
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    
                           


                <div class="modal-content">
                <div class="modal-close-area modal-close-df">
                <a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>
                </div>
                <div class="modal-body">
                <div class="modal-login-form-inner">

                <div class="row">
                <div class="col-lg-12">
                <div class="basic-login-inner modal-basic-inner">
                <h3>User's Account Deposit Status Updates</h3>
               
                <!--<span>Please do note that, do not add money or approve money for a client deposit to investment, if they have a an existing investment running. if not, their investment will be lost. </span>-->
                
                
                <form action="" method="post" name="deposit">
                

                    <input type="hidden" class="form-control" name="user_id" value="<?php echo $row['user_id'] ?>" >
              
                    <input type="hidden" class="form-control" name="id" value="<?php echo $row['id'] ?>" disabled>
              

                <div class="form-group">
                    <label for="country">Username:</label>
                    <input type="text" class="form-control" name="username" value="<?php echo $row['username'] ?>" >
                </div>

                <div class="form-group">
                    <label for="country">Email:</label>
                    <input type="text" class="form-control" name="email" value="<?php echo $row['email'] ?>" >
                </div>



                <div class="form-group">
                    <label for="country">Mean of Payment:</label>
                    <input type="text" readonly class="form-control" name="payment" value="<?php echo $row['coin']; ?>" >
                    
                    Paid to 
                     <input type="text"  class="form-control" name="days" value="<?php echo $row['address']; ?>" >
                </div>
                
                <div class="form-group">
                    <label for="amount">Amount User Deposited:</label>
                    <input type="text" class="form-control" name="amount" value="<?php echo $row['amount'] ?>" required>
                 </div>


                <hr>
                  <b>Referral Commission</b>
                  <hr>
                  <hr>
                  
                     <div class="form-group">
                    <label for="amount">Upline Username:</label>
                    <input type="text" class="form-control" name="ref" value="<?php echo $row['ref'] ?>" >
                 </div>
                  
                  
                      <div class="form-group">
                    <label for="amount">Upline Email:</label>
                    <input type="text" class="form-control" name="ref_email" value="<?php echo $row['ref_email'] ?>" >
                 </div>
                  
                  
                      <div class="form-group">
                    <label for="amount">Upline Recieving Commission Pecentage:</label>
                    <input type="text" class="form-control" name="ref_commission" value="10" >
                 </div>
                  
        
           
   
                <!--<button type="submit" class="btn btn-lg btn-primary button" name="submit">Approve Deposit to Balance</button>-->
                
                  <button type="submit" class="btn btn-lg btn-primary button" name="activedepo">Approve Deposit</button>

                <a href="deldepo.php?trx=<?php echo $row['trx']; ?>" class="label theme-bg2 text-white f-12">Delete Deposit</a>
            </form>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                               


</div>
                        <?php include( 'inc/footer.php'); ?>