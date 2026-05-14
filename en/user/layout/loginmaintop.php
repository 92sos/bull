
<?php 
session_start();
  include('layout/newlogin/User.php');
  $user = new User();
  $errorMessage =  $user->login();



//header("location: index.php");         

  ?>
  
  
  
  
  <?php include_once 'layout/h.php'; 



//$reference = '';
$msgs = '';
 $ref = $_GET['ref'];


if (isset($_GET['ref'])) {
    include('layout/server.php');

    $reference = $db->real_escape_string($_GET['ref']);
   
    $sql = $db->prepare("SELECT * FROM users WHERE username=?");
    $sql->bind_param("s", $reference);
    $sql->execute();
    $result = $sql->get_result();

    if ($result->num_rows) {
        while ($rvw = $result->fetch_assoc()) {
            $reference_email = $rvw['email'];
            $reference_username = $rvw['username'];
            $reference_firstname = $rvw['firstname'];
        }
    } else {
        $msgs = 'done';
    }
} else {
    $msgs = 'not done';
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once './PHPMailer/Exception.php';
require_once './PHPMailer/PHPMailer.php';
require_once './PHPMailer/SMTP.php';

$msg = "";

// Initialize variables
$firstname = '';
$lastname = '';
$username = '';
$email = '';
$reference_email = '';
$upline = '';
$password_1 = '';
$password_2 = '';
$mobile = '';

// Check if the registration form is submitted
if (isset($_POST['reg_user'])) {
    // Include server-side validation script
    include('layout/server.php');

    // Get and sanitize user inputs
    $usercountry = stripslashes($db->real_escape_string($_POST['usercountry']));
    $username = $db->real_escape_string($_POST['username']);
     $firstname = $db->real_escape_string($_POST['firstname']);
      $lastname = $db->real_escape_string($_POST['lastname']);
    $email = $db->real_escape_string($_POST['email']);
    $reference_email = $db->real_escape_string($_POST['reference_email']);
    $upline = $db->real_escape_string($_POST['upline']);
    $password_1 = $db->real_escape_string($_POST['password_1']);
    $password_2 = $db->real_escape_string($_POST['password_2']);
    $mobile = $db->real_escape_string($_POST['mobile']);



        if ( $password_1 == "" || $email == "" ||  $password_1 != $password_2)
			$msg = "Please check your inputs!";
		else {
			 $sql = $db->query("SELECT id FROM users WHERE email='$email' or username='$username'");
			 if ($sql->num_rows > 0) {
			 	$msg = "Email or Username already Registered Try again!";
			 } else {



    // Basic form validation
    $errors = [];

    // Validate firstname
    // if (!preg_match("/^[a-zA-Z]+(?:[ '-][a-zA-Z]+)*$/", $firstname)) {
    //     $errors[] = "Fullname must contain only letters, spaces, hyphens, and apostrophes";
    // }

    // Validate username
   if (!preg_match("/^[a-zA-Z0-9]+$/", $username)) {
    $errors[] = "Username must contain only letters and numbers";
    }


    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    // Validate password length
    if (strlen($password_1) < 6) {
        $errors[] = "Password must be at least 6 characters long";
    }

    // Check if passwords match
    if ($password_1 !== $password_2) {
        $errors[] = "Passwords do not match";
    }

    // Check if there are any errors
    if (empty($errors)) {
        // Process registration
        // Hash the password
        $hashedPassword = $password_1;

        // Prepare the SQL statement
        $sql = $db->prepare("INSERT INTO users (firstname, lastname, usercountry, username, email, ref_by, password, mobile, provider_id, secured_pin)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        // Generate secure token for verification code  abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ
        $token = substr(str_shuffle('0123456789'), 0, 6);

        // Bind parameters and execute the statement
        $sql->bind_param("ssssssssss", $firstname, $lastname, $usercountry, $username, $email, $upline, $hashedPassword, $mobile, $reference_email, $token);

        if ($sql->execute()) {
            
            
            
            
       	        	//$mail = new PHPMailer(true);
					// $mail->isSMTP();
                    // $mail->Host = $siteurl;
                    // $mail->Port = 587;
                    // $mail->SMTPAuth = true;
                    // $mail->Username = 'noreply@'.$siteurl;
                    // $mail->Password = 'MAIL123pass';
                   	

 $mail = new PHPMailer();                   

// $mail->isSMTP();
// $mail->Host = $siteurl;
// $mail->SMTPAuth = true;
// $mail->Username = 'noreply@'.$siteurl;
// $mail->Password = 'MAIL123pass';
// $mail->SMTPSecure = tsl;
// $mail->Port = 587;
                   	
                   	
            // Registration successful
            // Send verification code to the user's email
          
          
            // $subject = "Email Verification Code - From SITE";
            // $message = "Your Email verification code is $token";
            // $sender = "From: support@ . $_ENV['siteurl']";

            // if (mail($email, $subject, $message, $sender)) {
            //     $info = "We've sent a verification code to your email - $email";
            // } else {
            //     $msg = "Failed while sending verification code!";
            // }

            // Further processing and email sending...
            
            
        
          
// Create a new PHPMailer instance
//$mail = new PHPMailer(true);

// Set the sender and recipient email addresses

$mail->setFrom($email_from, $sitename);
$mail->addReplyTo($email_from, $sitename);

$mail->addAddress($email);

// Set the email subject
$mail->Subject = "Welcome to  $sitename!";

// Enable HTML email
$mail->isHTML(true);

// Construct the email body
$mail->Body = "
    $headermail

    Hello $firstname ($username) <hr>
    <div>Hello!  <br></div>
    <div><font size='4'><b> Please verify your email address </b></font></div>
    <br><div><br></div>
    <div>Thank you for registering with Us. You are one step away from trading with our platform. <br>
    Please use this PIN code to verify your email address and complete your registration:
    <font size='5'><b> $token</b></font><hr>
    <font size='5'>  <span><a href='https://$siteurl/en/user/verify_email.php?email=$email'>https://$siteurl/en/user/verify_email.php?email=$email</a></span> -  Use this link to go back to account </font> <hr>
    <div><font size='2' color='#CC0000'>If you did not create an account, no further action is required, please disregard this message.&nbsp;</font><br></div></font></div>
    Team $sitename
     $footermail
";

// Set the alternative plain text body
$mail->AltBody = "To view the message, please use an HTML compatible email viewer.";

// Send the email
$mail->send();

// Clear the recipient addresses
$mail->ClearAddresses();

// Set the admin email address as the recipient
$mail->addAddress($email_from);

// Set the email subject for the admin
$mail->Subject = 'A New Member Registered Now';

// Construct the email body for the admin
$mail->Body = "
    <img src='https://" . $_ENV['subdomain'] . "." . $_ENV['siteurl'] . "/assets/logo.png'>
    <br><br>
    Hello! Admin of " . $_ENV['sitename'] . ",
    <br> You have a new member that registered on your website.
    <br><br>
    Details Below:
    <br>
    <br> <b>Fullname:</b> $firstname
    <br><b>Username:</b> $username
    <br> <b>Email:</b> <a href='mailto:$email'>$email</a>
    <br><br> 
    <a href='https://" . $_ENV['siteurl'] . "'> Https://" . $_ENV['siteurl'] . " </a>
";

// Send the email to the admin
$mail->Send();



echo "
<script type='text/javascript'>
    window.location.href = 'verify_email.php?email=$email&code=$token';
</script>";

// Redirect the user to the email confirmation page
header("Location: verify_email.php?email=$email&code=$token");

//  echo "
// <script type='text/javascript'>
//     window.location.href = 'verify_email.php?email=$email';
// </script>";

// Output a success message
$msg = "You have been registered Successfully! You can log in now!.
<br>
You are now an official member of this program. You can login your account to start investing with us and use all the services that are available for our members.
<br>
Important: Do not Provide your login and password to anyone!";
// Reset form fields
$firstname = '';
$username = '';
$email = '';
$password_1 = '';
$password_2 = '';

            
            
            
            
            
            
            
            
            
            
            
        } else {
            $msg = "Error: Registration failed. Please try again later.";
                 echo "
                    <script type='text/javascript'>
                        window.location.href = 'verify_email.php?email=$email&code=$token';
                    </script>";

        }
    } else {
        // Display error messages
        $msg = implode("<br>", $errors);
    }
}

}
    
}
?>







<?php 



$email = $_GET['email'];
 ?>





<?php
session_start(); // Start the session

if (isset($_REQUEST['contenttwofa'])) {
    // Sanitize email input to prevent SQL injection
    $email = $_GET['email'];

    // Get the secured_pin from the database
    $sql = "SELECT secured_pin FROM users WHERE email = '$email'";
    $result = mysqli_query($db, $sql);
    if ($result) {
        $obj = mysqli_fetch_object($result);
        $secured_pin = $obj->secured_pin;
        mysqli_free_result($result);
    } else {
        die("Database query failed: " . mysqli_error($db));
    }

    // Sanitize and trim the twofa input
    $twofa = $db->real_escape_string(trim($_POST['twofa']));
    
    if ($secured_pin != $twofa) {
        $msg = "Sorry, Incorrect Code";
    } else {
        // Check if the user exists
        $sql = "SELECT id, firstname, mobile FROM users WHERE email = '$email'";
        $result = mysqli_query($db, $sql);
        
        if ($result && mysqli_num_rows($result) > 0) {
            // Fetch user details
            $userDetails = mysqli_fetch_assoc($result);

            // Update user details
            $update_sql = "UPDATE users SET secured_pin = 'x0s0aqqw', status = 'Approved', updated_at = NOW() WHERE email = '$email'";
            if (mysqli_query($db, $update_sql)) {
                // Set session variables
                $_SESSION["id"] = $userDetails['id'];
                $_SESSION["username"] = $userDetails['fullname'] . " " . $userDetails['phone'];

                echo "<script type='text/javascript'>
                        alert('Email has been confirmed successfully!');
                        window.location.href = 'step1';
                      </script>";
            } else {
                $msg = "Error updating record: " . mysqli_error($db);
            }
        } else {
            $msg = "Forbidden";
        }
        mysqli_free_result($result);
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

    <!-- <script
      type="text/javascript"
      async=""
      src="./assets/static.hotjar.com/c/hotjar-1871831.js?sv=7"
    ></script>
    <script
      async=""
      src="./assets/script.hotjar.com/modules.f98993dba31a932bc912.js"
      charset="utf-8"
    ></script>
    <script
      async=""
      type="module"
      src="./assets/js.userflow.com/es2020/userflow.js"
    ></script> -->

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