
  
<?php



    
    require_once 'PHPMailer/Exception.php';
require_once 'PHPMailer/PHPMailer.php';
require_once 'PHPMailer/SMTP.php';


    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;
    


$error = '';
if(isset($_POST["email"]) && (!empty($_POST["email"]))){
$email = $_POST["email"];
$email = filter_var($email, FILTER_SANITIZE_EMAIL);
$email = filter_var($email, FILTER_VALIDATE_EMAIL);
if (!$email) {
  	$error .="<p>Invalid email address please type a valid email address!</p>";
	}else{
	$sel_query = "SELECT * FROM `users` WHERE email='".$email."'";
	$results = mysqli_query($db,$sel_query);
	$row = mysqli_num_rows($results);
	if ($row==""){
		$error .= "c";
		}
	}
	if($error!=""){
	//echo "<div class='error'>".$error."</div>
//	<br /><a href='javascript:history.go(-1)'>Go Back</a>";
		}else{
	$expFormat = mktime(date("H"), date("i"), date("s"), date("m")  , date("d")+1, date("Y"));
	$expDate = date("Y-m-d H:i:s",$expFormat);
	$key = md5(2418*2+$email);
	$addKey = substr(md5(uniqid(rand(),1)),3,10);
	$key = $key . $addKey;
// Insert Temp Table
mysqli_query($db,
"INSERT INTO `password_resets` (`email`, `unique_key`, `created_at`)
VALUES ('".$email."', '".$key."', '".$expDate."') ; ");

$output='<p>Dear Investor,</p>';
$output.='<p>Please click on the following link to reset your password.</p>';
$output.='<p>-------------------------------------------------------------</p>';
$output.='<p><a href="https://bullcrestcopy.com/en/user/reset.php?key='.$key.'&email='.$email.'&action=reset" target="_blank">https://bullcrestcopy.com/en/user/reset.php?key='.$key.'&email='.$email.'&action=reset</a></p>';		
$output.='<p>-------------------------------------------------------------</p>';
$output.='<p>Please be sure to copy the entire link into your browser, if you cant click the link above.
The link will expire after 1 day for security reason.</p>';
$output.='<p>If you did not request this forgotten password email, no action 
is needed, your password will not be reset. However, you may want to log into 
your account and change your security password as someone may have guessed it.</p>';   	
$output.='<p>Thanks for working with us,</p>';
$output.='<p>Best Regards</p>';
$body = $output; 
$subject = "Password Recovery";

$email_to = $email;
$fromserver = "$email_from"; 

$mail = new PHPMailer();


$mail->IsHTML(true);
$mail->From = "$email_from";
$mail->FromName = "$sitename - FORGOT PASSWORD";
$mail->Sender = $fromserver; // indicates ReturnPath header
$mail->Subject = $subject;
$mail->Body = $body;
$mail->AddAddress($email_to);
if(!$mail->Send()){
echo "Mailer Error: " . $mail->ErrorInfo;
}else{
echo "<div class='error'>
<p>An email has been sent to you with instructions on how to reset your password.</p>
</div><br /><br /><br />";
	}

		}	

}else{
?>




<et-login [app-info]="$resolve.appInfo" [ab-tests-results]="$resolve.abTestsResults"
    [country-by-ip]="$resolve.countryByIp" class="ng-scope" _nghost-ng-c385522607="" ng-version="16.2.12">
    <et-login-sts _ngcontent-ng-c385522607="" _nghost-ng-c4109333005="">
        <div _ngcontent-ng-c4109333005="" automation-id="login-sts-page" class="login-page page-flow-default">
            <div _ngcontent-ng-c4109333005="" class="ng-star-inserted">
                <div _ngcontent-ng-c4109333005="" automation-id="login-sts-wrapp" class="login-sts-wrapp">
                    
                  
                    <div _ngcontent-ng-c4109333005="" automation-id="login-sts-wrapp-title"
                        class="login-sts-title ets-title-secondary ng-star-inserted"><a href="https://<?php echo $siteurl;?>"
                            _ngcontent-ng-c4109333005="">  <img src="./assets/logo.png"  width="90px"/></a> <br>Forgot Password </div>
                    <!---->
                    <!---->
                    <div _ngcontent-ng-c4109333005="" automation-id="login-sts-sub-title" class="login-sub-title">
                    </div>
                    <!---->
                    
                    
                    
                    
                
                
                
                    <form _ngcontent-ng-c4109333005="" novalidate="" name="loginForm" method="POST" action="" autocomplete="off"
                        class="login-form rtl-responsive ng-untouched ng-pristine ng-invalid">
                        <div _ngcontent-ng-c4109333005="" class="input-row-ph rtl-responsive">
                            
                             <?php if ($errorMessage != '') { ?>
                  <div id="login-alert" style="color:red;" class=" alert alert-danger col-sm-12"><?php echo $errorMessage; ?></div>                            
                <?php } ?>
                            
                            <input
                                _ngcontent-ng-c4109333005="" formcontrolname="username" type="email"
                                automation-id="login-sts-username-input" id="username" autocomplete="off"
                                name="email" aria-required="true" aria-describedby="username-error"
                                class="input-row ng-untouched ng-pristine ng-invalid"><span _ngcontent-ng-c4109333005=""
                                id="two-line-username" class="two-line"></span><label _ngcontent-ng-c4109333005=""
                                id="form-label-username" for="username" class="form-label"> Email</label>
                            <div _ngcontent-ng-c4109333005="" id="username-error"
                                automation-id="login-sts-error-no-username" aria-live="assertive" class="input-error">
                                <!---->
                            </div>
                        </div>
                        
                        
                        
                        
                        
                       
                        
                        
                        <input type="submit"  _ngcontent-ng-c4109333005="" name="forgetpassword" automation-id="login-sts-btn-sign-in"
                            class="ets-button-basic ets-button-big ets-button-primary" value="Forgot Password">
                   
                        <!---->
                        
                        <!---->
                        <div _ngcontent-ng-c4109333005="" id="sign-up-link"
                            class="login-bottom-link w-login-sign-up ng-star-inserted"> Don't have an account? <button
                                _ngcontent-ng-c4109333005="" automation-id="login-sts-link-sign-up"
                                class="ets-link ets-link-primary"><a href="./signup.php">Sign up</a> </button></div>
                        <!---->
                    </form>
                    <!---->
                    <!---->
                </div>
            </div>
            <!---->
            <!---->
            <!---->
            <!---->
            <!---->
        </div>
    </et-login-sts>
</et-login>


     <?php } ?>

      <?php if ($error != '') { ?>
                                  
        
                
                
      <form action="" method="post">
       
      
        <div class="row">
          <div class="col-12">
           <p>No user is registered with this email address!</p>
          </div>
          <!-- /.col -->
        
          <!-- /.col -->
        </div>
      </form>
      
            <?php } ?>



                                     