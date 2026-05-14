


<?php
$error = '';

if (isset($_GET["key"]) && isset($_GET["email"])
&& isset($_GET["action"]) && ($_GET["action"]=="reset")
&& !isset($_POST["action"])){
$key = $_GET["key"];
$email = $_GET["email"];
$curDate = date("Y-m-d H:i:s");
$query = mysqli_query($db,"
SELECT * FROM `password_resets` WHERE `unique_key`='".$key."' and `email`='".$email."' and token != 'done' ;");
$row = mysqli_num_rows($query);
if ($row==""){
$error .= '<h2>Invalid Link</h2>
<p>The link is invalid/expired. Either you did not copy the correct link from the email, 
or you have already used the key in which case it is deactivated.</p>
<p><a href="login.php">Click here</a> to reset password.</p>';
	}else{
	$row = mysqli_fetch_assoc($query);
	$expDate = $row['created_at'];
	if ($expDate >= $curDate){
	?>




    





<et-login [app-info]="$resolve.appInfo" [ab-tests-results]="$resolve.abTestsResults"
    [country-by-ip]="$resolve.countryByIp" class="ng-scope" _nghost-ng-c385522607="" ng-version="16.2.12">
    <et-login-sts _ngcontent-ng-c385522607="" _nghost-ng-c4109333005="">
        <div _ngcontent-ng-c4109333005="" automation-id="login-sts-page" class="login-page page-flow-default">
            <div _ngcontent-ng-c4109333005="" class="ng-star-inserted">
                <div _ngcontent-ng-c4109333005="" automation-id="login-sts-wrapp" class="login-sts-wrapp">
                    
                  
                    <div _ngcontent-ng-c4109333005="" automation-id="login-sts-wrapp-title"
                        class="login-sts-title ets-title-secondary ng-star-inserted"><a href="https://<?php echo $siteurl;?>"
                            _ngcontent-ng-c4109333005="">  <img src="./assets/logo.png"  width="90px"/></a> <br>Account Recovery </div>
                    <!---->
                    <!---->
                    <div _ngcontent-ng-c4109333005="" automation-id="login-sts-sub-title" class="login-sub-title">
                    </div>
                    <!---->
                    
                    
                    
                    
                
                
                
                    <form _ngcontent-ng-c4109333005="" novalidate="" name="loginForm" method="POST" action="" autocomplete="off"
                        class="login-form rtl-responsive ng-untouched ng-pristine ng-invalid">

                         <input type="hidden" name="action" value="update" />
                                                <input type="hidden" name="_token" value="<?php echo $key;?>">

                        <div _ngcontent-ng-c4109333005="" class="input-row-ph rtl-responsive">
                            
                             <?php if ($errorMessage != '') { ?>
                  <div id="login-alert" style="color:red;" class=" alert alert-danger col-sm-12"><?php echo $errorMessage; ?></div>                            
                <?php } ?>
                            
                            <input
                                _ngcontent-ng-c4109333005="" formcontrolname="username" type="password"
                                automation-id="login-sts-username-input" id="password" autocomplete="off"
                                name="pass1" aria-required="true" aria-describedby="username-error"
                                class="input-row ng-untouched ng-pristine ng-invalid"><span _ngcontent-ng-c4109333005=""
                                id="two-line-username" class="two-line"></span><label _ngcontent-ng-c4109333005=""
                                id="form-label-username" for="password" class="form-label"> Password</label>
                            <div _ngcontent-ng-c4109333005="" id="username-error"
                                automation-id="login-sts-error-no-username" aria-live="assertive" class="input-error">
                                <!---->
                            </div>
                        </div>
                        
                        
                        
                        
                        
                        <div _ngcontent-ng-c4109333005="" class="input-row-ph rtl-responsive"><input
                                _ngcontent-ng-c4109333005="" formcontrolname="password"
                                automation-id="login-sts-password-input" id="password" autocomplete="off"
                                name="pass2" maxlength="32" aria-required="true"
                                class="input-row ng-untouched ng-pristine ng-invalid" type="password"><span
                                _ngcontent-ng-c4109333005="" id="two-line-password" class="two-line"></span><label
                                _ngcontent-ng-c4109333005="" id="form-label-password" for="password"
                                class="form-label">Confirm Password</label><button _ngcontent-ng-c4109333005="" type="button"
                                automation-id="toggle-password-btn" aria-label="Toggle Password Visibility"
                                class="toggle-password ets-plain-text">
                                <!---->
                                <!---->
                            </button>
                            <div _ngcontent-ng-c4109333005="" automation-id="login-sts-error-no-password"
                                class="input-error">
                                <!---->
                            </div>
                            <!---->
                        </div>
                        
                        
                          <input type="hidden" name="email" value="<?php echo $email;?>"/>




 <button  _ngcontent-ng-c4109333005=""  class="ets-button-basic ets-button-big ets-button-primary" type="submit" value= "Proceed" class="btn btn-primary">Reset </button>
                        <!---->
                        
                        <!---->
                        <div _ngcontent-ng-c4109333005="" id="sign-up-link"
                            class="login-bottom-link w-login-sign-up ng-star-inserted"> Have an account? <button
                                _ngcontent-ng-c4109333005="" automation-id="login-sts-link-sign-up"
                                class="ets-link ets-link-primary"><a href="./login">Sign in</a> </button></div>
                        <!---->
                    </form>
                    <!---->






                    
<?php
}else{
$error .= "<h2>Link Expired</h2>
<p>The link is expired. You are trying to use the expired link which as valid only 24 hours (1 days after request).<br /><br /></p>";
				}
		}
if($error!=""){
	echo "<div class='error'>".$error."</div><br />";
	}			
} // isset email key validate end


if(isset($_POST["email"]) && isset($_POST["action"]) && ($_POST["action"]=="update")){
$error="";
$pass1 = mysqli_real_escape_string($db,$_POST["pass1"]);
$pass2 = mysqli_real_escape_string($db,$_POST["pass2"]);
$email = $_POST["email"];
$curDate = date("Y-m-d H:i:s");
if ($pass1!=$pass2){
		$error .= "<p>Password do not match, both password should be same.<br /><br /></p>";
		}
	if($error!=""){
		echo "<div class='error'>".$error."</div><br />";
		}else{

$pass2 = md5($pass1);
mysqli_query($db,
"UPDATE `users` SET `password`='".$pass1."', `updated_at`='".$curDate."' WHERE `email`='".$email."';");	

mysqli_query($db,"UPDATE `password_resets` SET `token`='done'  WHERE `email`='".$email."';");		
	
echo '<div class="error"><p>Congratulations! Your password has been updated successfully.</p>
<p><a href="login.php">Click here</a> to Login.</p></div><br />';
		}		
}
?>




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