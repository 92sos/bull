<?php include( 'inc/head.php'); ?>


<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'PHPMailer/Exception.php';
require_once 'PHPMailer/PHPMailer.php';
require_once 'PHPMailer/SMTP.php';




$id=$_GET['id'];
//

  





	 if(isset($_POST['statusz']))  {
  
   
   
          
           $status = '';
           
                   $status = $db->real_escape_string($_POST['status']);
                     
            
                    $status = trim($_POST['status']);
                   
                    	
			$username = $db->real_escape_string($_POST['username']);
            $email = $db->real_escape_string($_POST['email']);
			


		$username = trim($_POST['username']);
        $email = trim($_POST['email']);
		

 
             
                    if ($id == "")
                    $msg = "Error";
            
                    else {
                        $db->query("UPDATE kyc SET status='$status'
                        WHERE id='$id'
                        ");


                          $db->query("UPDATE users SET kyc='verified'
                        WHERE username='$username'
                        ");
                        
                        
                        
                          try {
                        
                        
                    $mail = new PHPMailer(true);
                        
                    
                        //Recipients
                        $mail->setFrom('support@'.$siteurl);
                        $mail->addAddress($email);
                
                            
                        // Content
                        $mail->Subject = "KYC REQUEST STATUS - From $sitename";
                        $mail->isHTML(true);
                        $mail->Body = "
                         <img src='https://$siteurl/en/logo.png'>
                         <br><br>
                                Hello $username, 
                                               <br>  <br>

                                               Your KYC Request have been $status. 

                                            <br> <br>
                                            <a href='https://$siteurl/en/'> Https://$siteurl </a>
                                        
                                    ";

                        $mail->AltBody = "
                                        To view the message, please use an HTML compatible email viewer.
                                         ";
    
                        $mail->send();
                        
                        
              
            } catch (Exception $e) {
                // echo "
                // <script type='text/javascript'>
                //     alert('Message could not be sent. Mailer Error: {$mail->ErrorInfo}');
                // </script>"; 

            }
        
                        
                        
                         echo "
<script type='text/javascript'>
    alert('Your Have edited user's KYC status Successfully');
</script>"; 
        echo "
<script type='text/javascript'>
    window.location.href = 'kycs.php';
</script>"; 
                        
  
     
                         }
                             $msg = "good";
                    }
		










$sql="SELECT * FROM kyc WHERE id='$id'";
$query=mysqli_query($user->db, $sql);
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
                <h3>KYC REQUESTS Status Updates</h3>
                
                <form action="" method="post" name="room_category">
                
                 
                        <input type="hidden" class="form-control" name="id" value="<?php echo $row['id'] ?>" disabled>

                <div class="form-group">
                    <label for="country">Username:</label>
                    <input type="text" class="form-control" name="username" value="<?php echo $row['username'] ?>" readonly >
                </div>

                <div class="form-group">
                    <label for="country">Email Address:</label>
                    <input type="text" class="form-control" name="email" value="<?php echo $row['email'] ?>" readonly>
                </div>


                  <div class="form-group">
                    <label for="country">First Name:</label>
                    <input type="text" class="form-control" name="firstname" value="<?php echo $row['firstname'] ?>" readonly>
                </div>
                
                
                  <div class="form-group">
                    <label for="country">Last Name:</label>
                    <input type="text" class="form-control" name="lastname" value="<?php echo $row['lastname'] ?>" readonly>
                </div>
                
                
                 




                
                
                 <div class="form-group">
                    <label for="fullname">Id Front:</label>
                    <img src="../user/K7TYC7392075A/<?php echo $row['idfront'] ?>"  width="250px" ></p>
                   
                </div>
                

                <a href="../user/K7TYC7392075A/<?php echo $row['idfront'] ?>" >Download ID FRONT</a>
                
                
                 <div class="form-group">
                    <label for="fullname">Id Back:</label>
                    <img src="../user/K7TYC7392075A/<?php echo $row['idback'] ?>" width="250px" ></p>
                   
                </div>
            
             <a href="../user/K7TYC7392075A/<?php echo $row['idback'] ?>" >Download ID BACK</a>
   
                    <hr>
                    <hr>
                    
                 <div class="form-group">
                    <label for="country">Status Changes:</label>
                     <select type="hidden" class="form-control" name="status"  >
                        <option value="<?php echo $row['status'] ?>"><?php echo $row['status'] ?></option>
                        <option value="APPROVED"> Approved</option>
                         <!--<option value="REJECTED"> Reject</option>-->
                        </select>
                    
                </div>
                <button type="submit" class="btn btn-lg btn-primary button" name="statusz">Update</button>
              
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
