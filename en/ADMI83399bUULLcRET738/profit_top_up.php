
<?php
    include_once 'inc/head.php';
    ?>
    
                                    
<?php 

  
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'PHPMailer/Exception.php';
require_once 'PHPMailer/PHPMailer.php';
require_once 'PHPMailer/SMTP.php';



if (isset($_POST['addmoney'])) {
    
        



		include_once 'inc/server.php';
		$addamount = $db->real_escape_string($_POST['addamount']);
			$username = $db->real_escape_string($_POST['username']);
            $email = $db->real_escape_string($_POST['email']);
			

		
		$addamount = trim($_POST['addamount']);
		$username = trim($_POST['username']);
        $email = trim($_POST['email']);
		

 

    

	 if ($username == "$username") {
			 $sql = $db->query("SELECT username FROM users WHERE username='$username'");
			

                $db->query("UPDATE users SET current_trading = current_trading + $addamount WHERE username = '$username'");
                
                
                  try {
                        
                        
                    $mail = new PHPMailer(true);
                        
                    
                        //Recipients
                        $mail->setFrom('support@atlascopytrade.com');
                        $mail->addAddress($email);
                
                            
                        // Content
                        $mail->Subject = "Newsletter From ".$data['sitename']."";
                        $mail->isHTML(true);
                        $mail->Body = "
                         <img src='https://atlascopytrade.com/logo.png'>
                         <br><br>
                                Hello $username, 
                                               <br>  <br>

                                                An Amount of ($$addamount) have been added to your ROI(Profit) balance

                                            <br> <br>
                                            <a href='https://".$data['siteurl']."'> Https://".$data['siteurl']." </a>
                                        
                                    ";

                        $mail->AltBody = "
                                        To view the message, please use an HTML compatible email viewer.
                                         ";
    
                        $mail->send();
                        
                        
              
            } catch (Exception $e) {
                echo "
                <script type='text/javascript'>
                    alert('Message could not be sent. Mailer Error: {$mail->ErrorInfo}');
                </script>"; 

            }
        
        
        
        // echo "
        // <script type='text/javascript'>
        //     alert('Your Have Sent Message to all registered Clients on your website Successfully');
        // </script>"; 


        
//exit();
echo "
<script type='text/javascript'>
    alert('Your Have Updated  Clients ROI / PROFIT Successfully');
</script>"; 
			 }
}
    
            ?>




 <!-- [ Main Content ] start -->
    <div class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <!-- [ breadcrumb ] start -->
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    <div class="page-header-title">
                                        <h5 class="m-b-10">Admin Adding Funds to User</h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="index.php"><i class="feather icon-home"></i></a></li>
                                       
                                        <li class="breadcrumb-item"><a href="#">Profit fundings</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ breadcrumb ] end -->
                    <div class="main-body">
                        <div class="page-wrapper">
                            <!-- [ Main Content ] start -->
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Top-up Profit Funds</h5>
                                        </div>
                                        <div class="card-body">
                                            <h5>Note: This money will reflect on their Account Balance</h5>
                                            <hr>
                                            <div class="row">
                                                <div class="col-md-12">
                                                <form action="" method="POST">
                    
                                       <div class="card-body">
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label class="font-weight-bold">Amount to Top Up   <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Amount" name="addamount" required="">
                            </div>
                            
                        
                           
                           
                            <div class="form-group col-md-12">
                                <label class="font-weight-bold">Username for a specific user <span class="text-danger">*</span></label>
                                
                                
                                <select name="username" class="form-control">
                                    <option value="null">Select Username</option>
                                    
                                    <?php
                                    
                                    $ret=mysqli_query($db,"select * from users  ORDER BY id DESC 
                                    LIMIT 2000");
                                    $num=mysqli_num_rows($ret);
                                    if($num>0)
                                    {
                                    while ($row=mysqli_fetch_array($ret)) {

                                    ?>


                                    <option value="<?php echo $row['username']; ?>"><?php echo $row['username']; ?></option>

                                    <?php } } else{ ?>


                                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <strong>Notice!</strong> No Record found
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                    </button>
                                    </div>


                                    <?php } ?>
                                    </select>
                                    
                                    
                              
                            </div>
                            
                            
                            
                            
                            
                            
                            
                            
                            
                            <div class="form-group col-md-12">
                                <label class="font-weight-bold">Please Confirm the Username  <span class="text-danger">*</span></label>
                                
                                
                                <select name="email" class="form-control">
                                    <option value="null">Select Username</option>
                                    
                                    <?php
                                    
                                    $ret=mysqli_query($db,"select * from users  ORDER BY id DESC 
                                    LIMIT 2000");
                                    $num=mysqli_num_rows($ret);
                                    if($num>0)
                                    {
                                    while ($row=mysqli_fetch_array($ret)) {

                                    ?>


                                    <option value="<?php echo $row['email']; ?>"><?php echo $row['username']; ?></option>

                                    <?php } } else{ ?>


                                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <strong>Notice!</strong> No Record found
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                    </button>
                                    </div>


                                    <?php } ?>
                                    </select>
                                    
                                    
                              
                            </div>
                            
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="form-row">
                            <div class="form-group col-md-12 text-center">
                                <button type="submit" name="addmoney" class="btn btn-primary">Add Amount</button>
                            </div>
                        </div>
                    </div>

                </form>
      
                                                </div>
                                              
                                            </div>
                                          
                                            </div>
                                        </div>
                                    </div>

                                    <?php
                                    include_once 'inc/footer.php';
                                    ?>

          