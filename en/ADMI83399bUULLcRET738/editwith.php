<?php include( 'inc/head.php'); ?>




<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'PHPMailer/Exception.php';
require_once 'PHPMailer/PHPMailer.php';
require_once 'PHPMailer/SMTP.php';

if (isset($_REQUEST['submitX'])) {
    // Validate and sanitize input
    $message = trim($db->real_escape_string($_POST['message']));
    $amount = $db->real_escape_string($_POST['amount']);
     $email = $db->real_escape_string($_POST['email']);
      $username = $db->real_escape_string($_POST['username']);
    $user_id = $db->real_escape_string($_POST['user_id']);
    $trx = isset($_GET['trx']) ? $db->real_escape_string($_GET['trx']) : '';

    if (!empty($trx)) {
        // Execute your queries with proper error handling
        $result1 = $db->query("UPDATE withdrawals SET status = 'CONFIRMED', codestatus = '1' WHERE trx = '$trx'");
        $result2 = $db->query("UPDATE users SET total_withdrawal = total_withdrawal + $amount WHERE id='$user_id'");

        if ($result1 && $result2) {
            try {
               // $mail = new PHPMailer(true);




 $mail = new PHPMailer();                   

$mail->isSMTP();
$mail->Host = $siteurl;
$mail->SMTPAuth = true;
$mail->Username = 'noreply@'.$siteurl;
$mail->Password = 'MAIL123pass';
$mail->SMTPSecure = tsl;
$mail->Port = 587;



                // Recipients
                $mail->setFrom('noreply@'. $siteurl, $sitename);
                $mail->addAddress($email, $username);

                $mail->Subject = "Your Withdraw Stats from $sitename";
                $mail->isHTML(true);
                $mail->Body = "$headermail $message $footermail";
                $mail->AltBody = "To view the message, please use an HTML compatible email viewer.";

                $mail->send();
                $mail->clearAddresses();

                $mail->setFrom($email_from, $sitename);
                $mail->addAddress($email_from);
                $mail->Subject = 'You have successfully approved Withdrawal on a user';
                $mail->Body = "Hello! Support Team of $sitename, <br> You have Successfully Approved A Withdrawal on a user on your website. <br><br> Details Below: <br><b>Withdrawal Username:</b> $username <br><b>Amount approved for Withdrawal:</b> $ $amount <br><b>Approved Withdrawal Email Address:</b> <a href='mailto:$email'>$email</a><br><br>To confirmed clients withdrawal status on their dashboard, go to your admin panel.<br><br><a href='https://$siteurl'>Https://$siteurl</a>";
                $mail->send();

                // Success alert and redirection
                echo "
                <script type='text/javascript'>
                    alert('Your have approved user withdrawal status Successfully');
                    window.location.href = 'withlog.php';
                </script>";
                exit;

            } catch (Exception $e) {
                error_log("Mailer Error: " . $mail->ErrorInfo);
                echo "<script>alert('Message could not be sent. Please try again later.');</script>";
            }

        } else {
            echo "Error updating records: " . $db->error;
        }
    } else {
        echo "Invalid transaction.";
    }
}

// Fetch withdrawal data
$trx = isset($_GET['trx']) ? $db->real_escape_string($_GET['trx']) : '';
$sql = "SELECT * FROM withdrawals WHERE trx='$trx'";
$query = mysqli_query($user->db, $sql);
$row = mysqli_fetch_array($query);

?>


<script src="https://cdnjs.cloudflare.com/ajax/libs/ckeditor/4.8.0/ckeditor.js"></script>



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
                <h3>Withdrawal Status Updates</h3>
                
                <form action="" method="post" name="room_category">
                
                    <input type="text" class="form-control" name="user_id" value="<?php echo $row['user_id'] ?>" >

                        <input type="hidden" class="form-control" name="id" value="<?php echo $row['id'] ?>" disabled>

                <div class="form-group">
                    <label for="country">Username:</label>
                    <input type="text" class="form-control" name="username" value="<?php echo $row['username'] ?>" >
                </div>

                <div class="form-group">
                    <label for="country">Email Address:</label>
                    <input type="text" class="form-control" name="email" value="<?php echo $row['email'] ?>" >
                </div>

                <div class="form-group">
                    <label for="amount">Amount Requested for Withdrawal:</label>
                    <input type="text" class="form-control" name="amount" value="<?php echo $row['amount'] ?>" required>
                     </div>


                     <div class="form-group">
                    <label for="amount">Payment Type:</label>
                    <input type="text" class="form-control" name="method" value="<?php echo $row['coin'] ?>" required>
                     </div>


                
                <div class="form-group">
                <label for="amount"> Wallet Address you transfer the money to:</label>
           
                    <input type="text" class="form-control" name="bitcoin" value="<?php echo $row['address'] ?>" >
                </div>
            
            
            
            
            
                <div class="form-group col-md-12">
                            <label class="font-weight-bold">Message to User <span class="text-danger">*</span></label>
                            <!-- <input type="text" class="form-control" placeholder="Message" name="" required=""> -->
                            <textarea name="message" id="body" cols="30" rows="10" placeholder="Content">  Hello <?php echo $row['username'] ?>, <br><br>

Your Request for Withdrawal payment on your <?php echo $sitename; ?> wallet has been Approved.
<br><br>
$<?php echo $row['amount'] ?> has been successfully sent to your personal wallet account. <?php echo $row['address'] ?>

<br><br>
Best Regards,<br>
<?php echo $sitename ?><br>


                    
        
</textarea>
                        </div>
                                            
                                            
            
            
            
            
            
   
                <button type="submit" class="btn btn-lg btn-primary button" name="submitX">Update</button>
              
            </form>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                               


</div>
                        <?php include( 'inc/footer.php'); ?>
                        
                        <script>
	CKEDITOR.replace('body');
</script>
