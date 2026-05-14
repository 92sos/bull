<?php include_once 'layout/h.php'; ?>



<?php 
include('layout/newlogin/User.php');

$user = new User();
$user->loginStatus();
$message = '';
if(!empty($_POST["update"]) && $_POST["update"]) {
	$message = $user->editAccount();
}
$userDetail = $user->userDetails();

if(!empty($_POST["security"]) && $_POST["security"]) {
	$message = $user->editSecurity();
}
$userDetail = $user->userDetails();

if(!empty($userDetail["reason"])) {
            header("Location: index");
            exit(); // Make sure to exit after redirection
        }

?>



<?php
session_start();

// Assuming you have already included your database connection code
// require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // CSRF Protection
    if (!isset($_POST['_token']) || $_POST['_token'] !== $_SESSION['_token']) {
        echo "Invalid CSRF token.";
        exit;
    }

    // Sanitize and validate form data
    $email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
    $firstname = filter_var($_POST['firstname'], FILTER_SANITIZE_STRING);
    $lastname = filter_var($_POST['lastname'], FILTER_SANITIZE_STRING);
    $gender = filter_var($_POST['gender'], FILTER_SANITIZE_STRING);
    $address = filter_var($_POST['address'], FILTER_SANITIZE_STRING);
    $state = filter_var($_POST['state'], FILTER_SANITIZE_STRING);
    $city = filter_var($_POST['city'], FILTER_SANITIZE_STRING);
    $zip = filter_var($_POST['zip'], FILTER_SANITIZE_STRING);
    $experience = filter_var($_POST['experience'], FILTER_SANITIZE_STRING);
    $reason = filter_var($_POST['reason'], FILTER_SANITIZE_STRING);
    $asset = filter_var($_POST['asset'], FILTER_SANITIZE_STRING);
    $type = filter_var($_POST['type'], FILTER_SANITIZE_STRING);
    $manager = filter_var($_POST['manager'], FILTER_SANITIZE_STRING);
    $currency = filter_var($_POST['currency'], FILTER_SANITIZE_STRING);

 $levelofedu = filter_var($_POST['levelofedu'], FILTER_SANITIZE_STRING);
 $notrading = filter_var($_POST['notrading'], FILTER_SANITIZE_STRING);
 $totaltrading = filter_var($_POST['totaltrading'], FILTER_SANITIZE_STRING);
 $startingamount = filter_var($_POST['startingamount'], FILTER_SANITIZE_STRING);
 $alternativefin = filter_var($_POST['alternativefin'], FILTER_SANITIZE_STRING);
 $annualincome = filter_var($_POST['annualincome'], FILTER_SANITIZE_STRING);
$sourceofinitials = filter_var($_POST['sourceofinitials'], FILTER_SANITIZE_STRING);
 $sourceofongoing = filter_var($_POST['sourceofongoing'], FILTER_SANITIZE_STRING);
 
    // Update user details in the users table using prepared statements
    $stmt = $db->prepare("UPDATE users 
                          SET firstname = ?, lastname = ?, gender = ?, address = ?, state = ?, city = ?, zipcode = ?, 
                              experience = ?, reason = ?, asset = ?, type = ?, manager = ?, currency = ?, levelofedu = ?, notrading = ?, totaltrading = ?, startingamount = ?, alternativefin = ?, annualincome = ?, sourceofinitials = ?, sourceofongoing = ?
                          WHERE email = ?");
    $stmt->bind_param("ssssssssssssssssssssss", $firstname, $lastname, $gender, $address, $state, $city, $zip, $experience, $reason, $asset, $type, $manager, $currency, $levelofedu, $notrading, $totaltrading, $startingamount, $alternativefin, $annualincome, $sourceofinitials, $sourceofongoing, $email);

    if ($stmt->execute()) {
        echo "<script type='text/javascript'>
                alert('User details have been updated successfully!');
                window.location.href = 'index';
              </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $db->close();
} else {
    //echo "Invalid request method.";
}

// Generate CSRF token
$_SESSION['_token'] = bin2hex(random_bytes(16));

?>



<!DOCTYPE html>

<html lang="en">
    
    <title> User Data | <?php echo $sitename; ?></title>
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="viewport" content="width=device-width, maximum-scale=1.0, initial-scale=1.0">
    <meta name="theme-color" content="#fff">
    <meta name="format-detection" content="telephone=no">
    
     <link rel="shortcut icon" href="step/strongfront/icons/strongico.png" type="image/png">
    <link rel="apple-touch-icon" href="step/strongfront/icons/strongico.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="B - Home">
    
    <meta itemprop="name" content="<?php echo $sitename; ?> | Low Spread High Leverage CFD Stock &amp; Commodities Online Broker ">
    <meta itemprop="description" content="">
    <meta itemprop="image" content="step/strongfront/icons/62e1644a6eaf71658938442.jpeg">
    
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo $sitename; ?> | Low Spread High Leverage CFD Stock &amp; Commodities Online Broker">
    <meta property="og:description" content="Start copy trading with <?php echo $sitename; ?> and earn with experts on stock, CFD currencies, commodities, indices, bonds, options, metals &amp; more safely and securely.">
    <meta property="og:image" content="step/strongfront/icons/62e1644a6eaf71658938442.jpeg">
    <meta property="og:image:type" content="image/jpeg">
        <meta property="og:image:width" content="600">
    <meta property="og:image:height" content="315">
    <meta property="og:url" content="">
      
        
        <meta name="description" content="Start copy trading with <?php echo $sitename; ?> and earn with experts on stock, CFD currencies, commodities, indices, bonds, options, metals &amp; more safely and securely.">
<meta name="keywords" content="Trading, Forex broker, Online forex trading, Crypto, Bitcoin, Forex, MetaTrader4, MetaTrader5, BullCopytrade, (BCT) ">
        
        
        
    <link rel="preconnect" href="https://fonts.gstatic.com/">
    
    
    <script src="step/dassets/popups.js.download"></script>
    <link rel="stylesheet" href="step/dassets/font-awesome.min.css">
    
    


    <link href="step/dassets/css2" rel="stylesheet">
    <link rel="stylesheet" media="all" href="step/dassets/app.css">
    <link rel="stylesheet" media="all" href="step/dassets/dropify.css">
 
    
    
    
    <script src="step/dassets/jquery-3.6.4.min.js.download"></script>
    <script src="step/dassets/sweetalert2@10"></script><style>.swal2-popup.swal2-toast{flex-direction:column;align-items:stretch;width:auto;padding:1.25em;overflow-y:hidden;background:#fff;box-shadow:0 0 .625em #d9d9d9}.swal2-popup.swal2-toast .swal2-header{flex-direction:row;padding:0}.swal2-popup.swal2-toast .swal2-title{flex-grow:1;justify-content:flex-start;margin:0 .625em;font-size:1em}.swal2-popup.swal2-toast .swal2-loading{justify-content:center}.swal2-popup.swal2-toast .swal2-input{height:2em;margin:.3125em auto;font-size:1em}.swal2-popup.swal2-toast .swal2-validation-message{font-size:1em}.swal2-popup.swal2-toast .swal2-footer{margin:.5em 0 0;padding:.5em 0 0;font-size:.8em}.swal2-popup.swal2-toast .swal2-close{position:static;width:.8em;height:.8em;line-height:.8}.swal2-popup.swal2-toast .swal2-content{justify-content:flex-start;margin:0 .625em;padding:0;font-size:1em;text-align:initial}.swal2-popup.swal2-toast .swal2-html-container{padding:.625em 0 0}.swal2-popup.swal2-toast .swal2-html-container:empty{padding:0}.swal2-popup.swal2-toast .swal2-icon{width:2em;min-width:2em;height:2em;margin:0 .5em 0 0}.swal2-popup.swal2-toast .swal2-icon .swal2-icon-content{display:flex;align-items:center;font-size:1.8em;font-weight:700}@media all and (-ms-high-contrast:none),(-ms-high-contrast:active){.swal2-popup.swal2-toast .swal2-icon .swal2-icon-content{font-size:.25em}}.swal2-popup.swal2-toast .swal2-icon.swal2-success .swal2-success-ring{width:2em;height:2em}.swal2-popup.swal2-toast .swal2-icon.swal2-error [class^=swal2-x-mark-line]{top:.875em;width:1.375em}.swal2-popup.swal2-toast .swal2-icon.swal2-error [class^=swal2-x-mark-line][class$=left]{left:.3125em}.swal2-popup.swal2-toast .swal2-icon.swal2-error [class^=swal2-x-mark-line][class$=right]{right:.3125em}.swal2-popup.swal2-toast .swal2-actions{flex:1;flex-basis:auto!important;align-self:stretch;width:auto;height:2.2em;height:auto;margin:0 .3125em;margin-top:.3125em;padding:0}.swal2-popup.swal2-toast .swal2-styled{margin:.125em .3125em;padding:.3125em .625em;font-size:1em}.swal2-popup.swal2-toast .swal2-styled:focus{box-shadow:0 0 0 1px #fff,0 0 0 3px rgba(100,150,200,.5)}.swal2-popup.swal2-toast .swal2-success{border-color:#a5dc86}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-circular-line]{position:absolute;width:1.6em;height:3em;transform:rotate(45deg);border-radius:50%}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-circular-line][class$=left]{top:-.8em;left:-.5em;transform:rotate(-45deg);transform-origin:2em 2em;border-radius:4em 0 0 4em}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-circular-line][class$=right]{top:-.25em;left:.9375em;transform-origin:0 1.5em;border-radius:0 4em 4em 0}.swal2-popup.swal2-toast .swal2-success .swal2-success-ring{width:2em;height:2em}.swal2-popup.swal2-toast .swal2-success .swal2-success-fix{top:0;left:.4375em;width:.4375em;height:2.6875em}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-line]{height:.3125em}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-line][class$=tip]{top:1.125em;left:.1875em;width:.75em}.swal2-popup.swal2-toast .swal2-success [class^=swal2-success-line][class$=long]{top:.9375em;right:.1875em;width:1.375em}.swal2-popup.swal2-toast .swal2-success.swal2-icon-show .swal2-success-line-tip{-webkit-animation:swal2-toast-animate-success-line-tip .75s;animation:swal2-toast-animate-success-line-tip .75s}.swal2-popup.swal2-toast .swal2-success.swal2-icon-show .swal2-success-line-long{-webkit-animation:swal2-toast-animate-success-line-long .75s;animation:swal2-toast-animate-success-line-long .75s}.swal2-popup.swal2-toast.swal2-show{-webkit-animation:swal2-toast-show .5s;animation:swal2-toast-show .5s}.swal2-popup.swal2-toast.swal2-hide{-webkit-animation:swal2-toast-hide .1s forwards;animation:swal2-toast-hide .1s forwards}.swal2-container{display:flex;position:fixed;z-index:1060;top:0;right:0;bottom:0;left:0;flex-direction:row;align-items:center;justify-content:center;padding:.625em;overflow-x:hidden;transition:background-color .1s;-webkit-overflow-scrolling:touch}.swal2-container.swal2-backdrop-show,.swal2-container.swal2-noanimation{background:rgba(0,0,0,.4)}.swal2-container.swal2-backdrop-hide{background:0 0!important}.swal2-container.swal2-top{align-items:flex-start}.swal2-container.swal2-top-left,.swal2-container.swal2-top-start{align-items:flex-start;justify-content:flex-start}.swal2-container.swal2-top-end,.swal2-container.swal2-top-right{align-items:flex-start;justify-content:flex-end}.swal2-container.swal2-center{align-items:center}.swal2-container.swal2-center-left,.swal2-container.swal2-center-start{align-items:center;justify-content:flex-start}.swal2-container.swal2-center-end,.swal2-container.swal2-center-right{align-items:center;justify-content:flex-end}.swal2-container.swal2-bottom{align-items:flex-end}.swal2-container.swal2-bottom-left,.swal2-container.swal2-bottom-start{align-items:flex-end;justify-content:flex-start}.swal2-container.swal2-bottom-end,.swal2-container.swal2-bottom-right{align-items:flex-end;justify-content:flex-end}.swal2-container.swal2-bottom-end>:first-child,.swal2-container.swal2-bottom-left>:first-child,.swal2-container.swal2-bottom-right>:first-child,.swal2-container.swal2-bottom-start>:first-child,.swal2-container.swal2-bottom>:first-child{margin-top:auto}.swal2-container.swal2-grow-fullscreen>.swal2-modal{display:flex!important;flex:1;align-self:stretch;justify-content:center}.swal2-container.swal2-grow-row>.swal2-modal{display:flex!important;flex:1;align-content:center;justify-content:center}.swal2-container.swal2-grow-column{flex:1;flex-direction:column}.swal2-container.swal2-grow-column.swal2-bottom,.swal2-container.swal2-grow-column.swal2-center,.swal2-container.swal2-grow-column.swal2-top{align-items:center}.swal2-container.swal2-grow-column.swal2-bottom-left,.swal2-container.swal2-grow-column.swal2-bottom-start,.swal2-container.swal2-grow-column.swal2-center-left,.swal2-container.swal2-grow-column.swal2-center-start,.swal2-container.swal2-grow-column.swal2-top-left,.swal2-container.swal2-grow-column.swal2-top-start{align-items:flex-start}.swal2-container.swal2-grow-column.swal2-bottom-end,.swal2-container.swal2-grow-column.swal2-bottom-right,.swal2-container.swal2-grow-column.swal2-center-end,.swal2-container.swal2-grow-column.swal2-center-right,.swal2-container.swal2-grow-column.swal2-top-end,.swal2-container.swal2-grow-column.swal2-top-right{align-items:flex-end}.swal2-container.swal2-grow-column>.swal2-modal{display:flex!important;flex:1;align-content:center;justify-content:center}.swal2-container.swal2-no-transition{transition:none!important}.swal2-container:not(.swal2-top):not(.swal2-top-start):not(.swal2-top-end):not(.swal2-top-left):not(.swal2-top-right):not(.swal2-center-start):not(.swal2-center-end):not(.swal2-center-left):not(.swal2-center-right):not(.swal2-bottom):not(.swal2-bottom-start):not(.swal2-bottom-end):not(.swal2-bottom-left):not(.swal2-bottom-right):not(.swal2-grow-fullscreen)>.swal2-modal{margin:auto}@media all and (-ms-high-contrast:none),(-ms-high-contrast:active){.swal2-container .swal2-modal{margin:0!important}}.swal2-popup{display:none;position:relative;box-sizing:border-box;flex-direction:column;justify-content:center;width:32em;max-width:100%;padding:1.25em;border:none;border-radius:5px;background:#fff;font-family:inherit;font-size:1rem}.swal2-popup:focus{outline:0}.swal2-popup.swal2-loading{overflow-y:hidden}.swal2-header{display:flex;flex-direction:column;align-items:center;padding:0 1.8em}.swal2-title{position:relative;max-width:100%;margin:0 0 .4em;padding:0;color:#595959;font-size:1.875em;font-weight:600;text-align:center;text-transform:none;word-wrap:break-word}.swal2-actions{display:flex;z-index:1;box-sizing:border-box;flex-wrap:wrap;align-items:center;justify-content:center;width:100%;margin:1.25em auto 0;padding:0}.swal2-actions:not(.swal2-loading) .swal2-styled[disabled]{opacity:.4}.swal2-actions:not(.swal2-loading) .swal2-styled:hover{background-image:linear-gradient(rgba(0,0,0,.1),rgba(0,0,0,.1))}.swal2-actions:not(.swal2-loading) .swal2-styled:active{background-image:linear-gradient(rgba(0,0,0,.2),rgba(0,0,0,.2))}.swal2-loader{display:none;align-items:center;justify-content:center;width:2.2em;height:2.2em;margin:0 1.875em;-webkit-animation:swal2-rotate-loading 1.5s linear 0s infinite normal;animation:swal2-rotate-loading 1.5s linear 0s infinite normal;border-width:.25em;border-style:solid;border-radius:100%;border-color:#2778c4 transparent #2778c4 transparent}.swal2-styled{margin:.3125em;padding:.625em 1.1em;box-shadow:none;font-weight:500}.swal2-styled:not([disabled]){cursor:pointer}.swal2-styled.swal2-confirm{border:0;border-radius:.25em;background:initial;background-color:#2778c4;color:#fff;font-size:1em}.swal2-styled.swal2-deny{border:0;border-radius:.25em;background:initial;background-color:#d14529;color:#fff;font-size:1em}.swal2-styled.swal2-cancel{border:0;border-radius:.25em;background:initial;background-color:#757575;color:#fff;font-size:1em}.swal2-styled:focus{outline:0;box-shadow:0 0 0 3px rgba(100,150,200,.5)}.swal2-styled::-moz-focus-inner{border:0}.swal2-footer{justify-content:center;margin:1.25em 0 0;padding:1em 0 0;border-top:1px solid #eee;color:#545454;font-size:1em}.swal2-timer-progress-bar-container{position:absolute;right:0;bottom:0;left:0;height:.25em;overflow:hidden;border-bottom-right-radius:5px;border-bottom-left-radius:5px}.swal2-timer-progress-bar{width:100%;height:.25em;background:rgba(0,0,0,.2)}.swal2-image{max-width:100%;margin:1.25em auto}.swal2-close{position:absolute;z-index:2;top:0;right:0;align-items:center;justify-content:center;width:1.2em;height:1.2em;padding:0;overflow:hidden;transition:color .1s ease-out;border:none;border-radius:5px;background:0 0;color:#ccc;font-family:serif;font-size:2.5em;line-height:1.2;cursor:pointer}.swal2-close:hover{transform:none;background:0 0;color:#f27474}.swal2-close:focus{outline:0;box-shadow:inset 0 0 0 3px rgba(100,150,200,.5)}.swal2-close::-moz-focus-inner{border:0}.swal2-content{z-index:1;justify-content:center;margin:0;padding:0 1.6em;color:#545454;font-size:1.125em;font-weight:400;line-height:normal;text-align:center;word-wrap:break-word}.swal2-checkbox,.swal2-file,.swal2-input,.swal2-radio,.swal2-select,.swal2-textarea{margin:1em auto}.swal2-file,.swal2-input,.swal2-textarea{box-sizing:border-box;width:100%;transition:border-color .3s,box-shadow .3s;border:1px solid #d9d9d9;border-radius:.1875em;background:inherit;box-shadow:inset 0 1px 1px rgba(0,0,0,.06);color:inherit;font-size:1.125em}.swal2-file.swal2-inputerror,.swal2-input.swal2-inputerror,.swal2-textarea.swal2-inputerror{border-color:#f27474!important;box-shadow:0 0 2px #f27474!important}.swal2-file:focus,.swal2-input:focus,.swal2-textarea:focus{border:1px solid #b4dbed;outline:0;box-shadow:0 0 0 3px rgba(100,150,200,.5)}.swal2-file::-moz-placeholder,.swal2-input::-moz-placeholder,.swal2-textarea::-moz-placeholder{color:#ccc}.swal2-file:-ms-input-placeholder,.swal2-input:-ms-input-placeholder,.swal2-textarea:-ms-input-placeholder{color:#ccc}.swal2-file::placeholder,.swal2-input::placeholder,.swal2-textarea::placeholder{color:#ccc}.swal2-range{margin:1em auto;background:#fff}.swal2-range input{width:80%}.swal2-range output{width:20%;color:inherit;font-weight:600;text-align:center}.swal2-range input,.swal2-range output{height:2.625em;padding:0;font-size:1.125em;line-height:2.625em}.swal2-input{height:2.625em;padding:0 .75em}.swal2-input[type=number]{max-width:10em}.swal2-file{background:inherit;font-size:1.125em}.swal2-textarea{height:6.75em;padding:.75em}.swal2-select{min-width:50%;max-width:100%;padding:.375em .625em;background:inherit;color:inherit;font-size:1.125em}.swal2-checkbox,.swal2-radio{align-items:center;justify-content:center;background:#fff;color:inherit}.swal2-checkbox label,.swal2-radio label{margin:0 .6em;font-size:1.125em}.swal2-checkbox input,.swal2-radio input{flex-shrink:0;margin:0 .4em}.swal2-input-label{display:flex;justify-content:center;margin:1em auto}.swal2-validation-message{align-items:center;justify-content:center;margin:0 -2.7em;padding:.625em;overflow:hidden;background:#f0f0f0;color:#666;font-size:1em;font-weight:300}.swal2-validation-message::before{content:"!";display:inline-block;width:1.5em;min-width:1.5em;height:1.5em;margin:0 .625em;border-radius:50%;background-color:#f27474;color:#fff;font-weight:600;line-height:1.5em;text-align:center}.swal2-icon{position:relative;box-sizing:content-box;justify-content:center;width:5em;height:5em;margin:1.25em auto 1.875em;border:.25em solid transparent;border-radius:50%;border-color:#000;font-family:inherit;line-height:5em;cursor:default;-webkit-user-select:none;-moz-user-select:none;-ms-user-select:none;user-select:none}.swal2-icon .swal2-icon-content{display:flex;align-items:center;font-size:3.75em}.swal2-icon.swal2-error{border-color:#f27474;color:#f27474}.swal2-icon.swal2-error .swal2-x-mark{position:relative;flex-grow:1}.swal2-icon.swal2-error [class^=swal2-x-mark-line]{display:block;position:absolute;top:2.3125em;width:2.9375em;height:.3125em;border-radius:.125em;background-color:#f27474}.swal2-icon.swal2-error [class^=swal2-x-mark-line][class$=left]{left:1.0625em;transform:rotate(45deg)}.swal2-icon.swal2-error [class^=swal2-x-mark-line][class$=right]{right:1em;transform:rotate(-45deg)}.swal2-icon.swal2-error.swal2-icon-show{-webkit-animation:swal2-animate-error-icon .5s;animation:swal2-animate-error-icon .5s}.swal2-icon.swal2-error.swal2-icon-show .swal2-x-mark{-webkit-animation:swal2-animate-error-x-mark .5s;animation:swal2-animate-error-x-mark .5s}.swal2-icon.swal2-warning{border-color:#facea8;color:#f8bb86}.swal2-icon.swal2-info{border-color:#9de0f6;color:#3fc3ee}.swal2-icon.swal2-question{border-color:#c9dae1;color:#87adbd}.swal2-icon.swal2-success{border-color:#a5dc86;color:#a5dc86}.swal2-icon.swal2-success [class^=swal2-success-circular-line]{position:absolute;width:3.75em;height:7.5em;transform:rotate(45deg);border-radius:50%}.swal2-icon.swal2-success [class^=swal2-success-circular-line][class$=left]{top:-.4375em;left:-2.0635em;transform:rotate(-45deg);transform-origin:3.75em 3.75em;border-radius:7.5em 0 0 7.5em}.swal2-icon.swal2-success [class^=swal2-success-circular-line][class$=right]{top:-.6875em;left:1.875em;transform:rotate(-45deg);transform-origin:0 3.75em;border-radius:0 7.5em 7.5em 0}.swal2-icon.swal2-success .swal2-success-ring{position:absolute;z-index:2;top:-.25em;left:-.25em;box-sizing:content-box;width:100%;height:100%;border:.25em solid rgba(165,220,134,.3);border-radius:50%}.swal2-icon.swal2-success .swal2-success-fix{position:absolute;z-index:1;top:.5em;left:1.625em;width:.4375em;height:5.625em;transform:rotate(-45deg)}.swal2-icon.swal2-success [class^=swal2-success-line]{display:block;position:absolute;z-index:2;height:.3125em;border-radius:.125em;background-color:#a5dc86}.swal2-icon.swal2-success [class^=swal2-success-line][class$=tip]{top:2.875em;left:.8125em;width:1.5625em;transform:rotate(45deg)}.swal2-icon.swal2-success [class^=swal2-success-line][class$=long]{top:2.375em;right:.5em;width:2.9375em;transform:rotate(-45deg)}.swal2-icon.swal2-success.swal2-icon-show .swal2-success-line-tip{-webkit-animation:swal2-animate-success-line-tip .75s;animation:swal2-animate-success-line-tip .75s}.swal2-icon.swal2-success.swal2-icon-show .swal2-success-line-long{-webkit-animation:swal2-animate-success-line-long .75s;animation:swal2-animate-success-line-long .75s}.swal2-icon.swal2-success.swal2-icon-show .swal2-success-circular-line-right{-webkit-animation:swal2-rotate-success-circular-line 4.25s ease-in;animation:swal2-rotate-success-circular-line 4.25s ease-in}.swal2-progress-steps{flex-wrap:wrap;align-items:center;max-width:100%;margin:0 0 1.25em;padding:0;background:inherit;font-weight:600}.swal2-progress-steps li{display:inline-block;position:relative}.swal2-progress-steps .swal2-progress-step{z-index:20;flex-shrink:0;width:2em;height:2em;border-radius:2em;background:#2778c4;color:#fff;line-height:2em;text-align:center}.swal2-progress-steps .swal2-progress-step.swal2-active-progress-step{background:#2778c4}.swal2-progress-steps .swal2-progress-step.swal2-active-progress-step~.swal2-progress-step{background:#add8e6;color:#fff}.swal2-progress-steps .swal2-progress-step.swal2-active-progress-step~.swal2-progress-step-line{background:#add8e6}.swal2-progress-steps .swal2-progress-step-line{z-index:10;flex-shrink:0;width:2.5em;height:.4em;margin:0 -1px;background:#2778c4}[class^=swal2]{-webkit-tap-highlight-color:transparent}.swal2-show{-webkit-animation:swal2-show .3s;animation:swal2-show .3s}.swal2-hide{-webkit-animation:swal2-hide .15s forwards;animation:swal2-hide .15s forwards}.swal2-noanimation{transition:none}.swal2-scrollbar-measure{position:absolute;top:-9999px;width:50px;height:50px;overflow:scroll}.swal2-rtl .swal2-close{right:auto;left:0}.swal2-rtl .swal2-timer-progress-bar{right:0;left:auto}@supports (-ms-accelerator:true){.swal2-range input{width:100%!important}.swal2-range output{display:none}}@media all and (-ms-high-contrast:none),(-ms-high-contrast:active){.swal2-range input{width:100%!important}.swal2-range output{display:none}}@-webkit-keyframes swal2-toast-show{0%{transform:translateY(-.625em) rotateZ(2deg)}33%{transform:translateY(0) rotateZ(-2deg)}66%{transform:translateY(.3125em) rotateZ(2deg)}100%{transform:translateY(0) rotateZ(0)}}@keyframes swal2-toast-show{0%{transform:translateY(-.625em) rotateZ(2deg)}33%{transform:translateY(0) rotateZ(-2deg)}66%{transform:translateY(.3125em) rotateZ(2deg)}100%{transform:translateY(0) rotateZ(0)}}@-webkit-keyframes swal2-toast-hide{100%{transform:rotateZ(1deg);opacity:0}}@keyframes swal2-toast-hide{100%{transform:rotateZ(1deg);opacity:0}}@-webkit-keyframes swal2-toast-animate-success-line-tip{0%{top:.5625em;left:.0625em;width:0}54%{top:.125em;left:.125em;width:0}70%{top:.625em;left:-.25em;width:1.625em}84%{top:1.0625em;left:.75em;width:.5em}100%{top:1.125em;left:.1875em;width:.75em}}@keyframes swal2-toast-animate-success-line-tip{0%{top:.5625em;left:.0625em;width:0}54%{top:.125em;left:.125em;width:0}70%{top:.625em;left:-.25em;width:1.625em}84%{top:1.0625em;left:.75em;width:.5em}100%{top:1.125em;left:.1875em;width:.75em}}@-webkit-keyframes swal2-toast-animate-success-line-long{0%{top:1.625em;right:1.375em;width:0}65%{top:1.25em;right:.9375em;width:0}84%{top:.9375em;right:0;width:1.125em}100%{top:.9375em;right:.1875em;width:1.375em}}@keyframes swal2-toast-animate-success-line-long{0%{top:1.625em;right:1.375em;width:0}65%{top:1.25em;right:.9375em;width:0}84%{top:.9375em;right:0;width:1.125em}100%{top:.9375em;right:.1875em;width:1.375em}}@-webkit-keyframes swal2-show{0%{transform:scale(.7)}45%{transform:scale(1.05)}80%{transform:scale(.95)}100%{transform:scale(1)}}@keyframes swal2-show{0%{transform:scale(.7)}45%{transform:scale(1.05)}80%{transform:scale(.95)}100%{transform:scale(1)}}@-webkit-keyframes swal2-hide{0%{transform:scale(1);opacity:1}100%{transform:scale(.5);opacity:0}}@keyframes swal2-hide{0%{transform:scale(1);opacity:1}100%{transform:scale(.5);opacity:0}}@-webkit-keyframes swal2-animate-success-line-tip{0%{top:1.1875em;left:.0625em;width:0}54%{top:1.0625em;left:.125em;width:0}70%{top:2.1875em;left:-.375em;width:3.125em}84%{top:3em;left:1.3125em;width:1.0625em}100%{top:2.8125em;left:.8125em;width:1.5625em}}@keyframes swal2-animate-success-line-tip{0%{top:1.1875em;left:.0625em;width:0}54%{top:1.0625em;left:.125em;width:0}70%{top:2.1875em;left:-.375em;width:3.125em}84%{top:3em;left:1.3125em;width:1.0625em}100%{top:2.8125em;left:.8125em;width:1.5625em}}@-webkit-keyframes swal2-animate-success-line-long{0%{top:3.375em;right:2.875em;width:0}65%{top:3.375em;right:2.875em;width:0}84%{top:2.1875em;right:0;width:3.4375em}100%{top:2.375em;right:.5em;width:2.9375em}}@keyframes swal2-animate-success-line-long{0%{top:3.375em;right:2.875em;width:0}65%{top:3.375em;right:2.875em;width:0}84%{top:2.1875em;right:0;width:3.4375em}100%{top:2.375em;right:.5em;width:2.9375em}}@-webkit-keyframes swal2-rotate-success-circular-line{0%{transform:rotate(-45deg)}5%{transform:rotate(-45deg)}12%{transform:rotate(-405deg)}100%{transform:rotate(-405deg)}}@keyframes swal2-rotate-success-circular-line{0%{transform:rotate(-45deg)}5%{transform:rotate(-45deg)}12%{transform:rotate(-405deg)}100%{transform:rotate(-405deg)}}@-webkit-keyframes swal2-animate-error-x-mark{0%{margin-top:1.625em;transform:scale(.4);opacity:0}50%{margin-top:1.625em;transform:scale(.4);opacity:0}80%{margin-top:-.375em;transform:scale(1.15)}100%{margin-top:0;transform:scale(1);opacity:1}}@keyframes swal2-animate-error-x-mark{0%{margin-top:1.625em;transform:scale(.4);opacity:0}50%{margin-top:1.625em;transform:scale(.4);opacity:0}80%{margin-top:-.375em;transform:scale(1.15)}100%{margin-top:0;transform:scale(1);opacity:1}}@-webkit-keyframes swal2-animate-error-icon{0%{transform:rotateX(100deg);opacity:0}100%{transform:rotateX(0);opacity:1}}@keyframes swal2-animate-error-icon{0%{transform:rotateX(100deg);opacity:0}100%{transform:rotateX(0);opacity:1}}@-webkit-keyframes swal2-rotate-loading{0%{transform:rotate(0)}100%{transform:rotate(360deg)}}@keyframes swal2-rotate-loading{0%{transform:rotate(0)}100%{transform:rotate(360deg)}}body.swal2-shown:not(.swal2-no-backdrop):not(.swal2-toast-shown){overflow:hidden}body.swal2-height-auto{height:auto!important}body.swal2-no-backdrop .swal2-container{top:auto;right:auto;bottom:auto;left:auto;max-width:calc(100% - .625em * 2);background-color:transparent!important}body.swal2-no-backdrop .swal2-container>.swal2-modal{box-shadow:0 0 10px rgba(0,0,0,.4)}body.swal2-no-backdrop .swal2-container.swal2-top{top:0;left:50%;transform:translateX(-50%)}body.swal2-no-backdrop .swal2-container.swal2-top-left,body.swal2-no-backdrop .swal2-container.swal2-top-start{top:0;left:0}body.swal2-no-backdrop .swal2-container.swal2-top-end,body.swal2-no-backdrop .swal2-container.swal2-top-right{top:0;right:0}body.swal2-no-backdrop .swal2-container.swal2-center{top:50%;left:50%;transform:translate(-50%,-50%)}body.swal2-no-backdrop .swal2-container.swal2-center-left,body.swal2-no-backdrop .swal2-container.swal2-center-start{top:50%;left:0;transform:translateY(-50%)}body.swal2-no-backdrop .swal2-container.swal2-center-end,body.swal2-no-backdrop .swal2-container.swal2-center-right{top:50%;right:0;transform:translateY(-50%)}body.swal2-no-backdrop .swal2-container.swal2-bottom{bottom:0;left:50%;transform:translateX(-50%)}body.swal2-no-backdrop .swal2-container.swal2-bottom-left,body.swal2-no-backdrop .swal2-container.swal2-bottom-start{bottom:0;left:0}body.swal2-no-backdrop .swal2-container.swal2-bottom-end,body.swal2-no-backdrop .swal2-container.swal2-bottom-right{right:0;bottom:0}@media print{body.swal2-shown:not(.swal2-no-backdrop):not(.swal2-toast-shown){overflow-y:scroll!important}body.swal2-shown:not(.swal2-no-backdrop):not(.swal2-toast-shown)>[aria-hidden=true]{display:none}body.swal2-shown:not(.swal2-no-backdrop):not(.swal2-toast-shown) .swal2-container{position:static!important}}body.swal2-toast-shown .swal2-container{background-color:transparent}body.swal2-toast-shown .swal2-container.swal2-top{top:0;right:auto;bottom:auto;left:50%;transform:translateX(-50%)}body.swal2-toast-shown .swal2-container.swal2-top-end,body.swal2-toast-shown .swal2-container.swal2-top-right{top:0;right:0;bottom:auto;left:auto}body.swal2-toast-shown .swal2-container.swal2-top-left,body.swal2-toast-shown .swal2-container.swal2-top-start{top:0;right:auto;bottom:auto;left:0}body.swal2-toast-shown .swal2-container.swal2-center-left,body.swal2-toast-shown .swal2-container.swal2-center-start{top:50%;right:auto;bottom:auto;left:0;transform:translateY(-50%)}body.swal2-toast-shown .swal2-container.swal2-center{top:50%;right:auto;bottom:auto;left:50%;transform:translate(-50%,-50%)}body.swal2-toast-shown .swal2-container.swal2-center-end,body.swal2-toast-shown .swal2-container.swal2-center-right{top:50%;right:0;bottom:auto;left:auto;transform:translateY(-50%)}body.swal2-toast-shown .swal2-container.swal2-bottom-left,body.swal2-toast-shown .swal2-container.swal2-bottom-start{top:auto;right:auto;bottom:0;left:0}body.swal2-toast-shown .swal2-container.swal2-bottom{top:auto;right:auto;bottom:0;left:50%;transform:translateX(-50%)}body.swal2-toast-shown .swal2-container.swal2-bottom-end,body.swal2-toast-shown .swal2-container.swal2-bottom-right{top:auto;right:0;bottom:0;left:auto}</style>
    <script>var viewportmeta = document.querySelector('meta[name="viewport"]');
if (viewportmeta) {
  if (screen.width < 375) {
    var newScale = screen.width / 375;
    viewportmeta.content = 'width=375, minimum-scale=' + newScale + ', maximum-scale=1.0, user-scalable=no, initial-scale=' + newScale + '';
  } else {
    viewportmeta.content = 'width=device-width, maximum-scale=1.0, initial-scale=1.0';
  }
}</script>


  
  
  <style>
            .swal2-container.swal2-center > .swal2-popup {
                background-color: white !important;
            }
            .swal2-html-container, .swal2-title {
                color: black !important;
            }
        </style></head>
  <body class="dark">
      
      <style>
           .showTrade {
                display: none!important;
            }
            a {
                text-decoration: none!important;
            }
                .counter{
            position: absolute;
            top: -4px;
            right: -4px;
            width: 16px;
            height: 16px;
            font-size: 10px;
            padding-top: 2px;
            font-weight: 600;
            background: #FF6628;
            border-radius: 50%;
            opacity: 1;
            color: white;
            }
            
            .bg-gray-gradient {
            background: -webkit-gradient(linear, left top, left bottom, from(#e1e1e1), to(#e1e1e1));
            background: -webkit-linear-gradient(top, #e1e1e1 0%, #e1e1e1 100%);
            background: -o-linear-gradient(top, #e1e1e1 0%, #e1e1e1 100%);
            background: linear-gradient(180deg, #e1e1e1 0%, #e1e1e1 100%);
        }
        
        .copy-link input {
    width: 100%;
    padding: 5px;
    border: 1px solid #d7d7d7;
    border-radius: 4px;
    transition: all .3s;
    padding-right: 70px;
}

select.form-control {
  &:not([size]):not([multiple]) {
    height: 56px!important;
  }



.fs-6 {
    font-size: 1.075rem!important;
}

/* styles.css or in your <style> tag in the Blade file */
.pagination-container {
    display: flex;
    justify-content: center;
    margin-top: 20px; /* Adjust as needed */
}

/* Customize the appearance of pagination links */
.pagination-container .pagination {
    display: flex;
    list-style: none;
    padding: 0;
    margin: 0;
}

.pagination-container .pagination li {
    margin: 0 5px; /* Adjust as needed */
}

.pagination-container .pagination a {
    display: block;
    padding: 8px 12px;
    text-decoration: none;
    color: #333;
    background-color: #fff;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.pagination-container .pagination a:hover {
    background-color: #eee;
}

/* Style the active page link */
.pagination-container .pagination .page-item.active .page-link {
    background-color: #3a64d1;
    color: white; 
    border-color: #3a64d1;
    padding: 8px 12px;
    text-decoration: none;
    border-radius: 4px;
    border: 1px solid #3a64d1;
}


        .bg-gray-light {
                background: #3f8cff00;
            }
            
            .bg-gray-text {
                color: #7c7c7c;
            }
            
    .d-flex {
    display: flex!important;
}
            .header__notification {
                cursor: pointer;
            }
            .swal2-styled.swal2-confirm {
                border: 0;
                border-radius: 0.25em;
                background: initial;
                background-color: #4fbf67!important;
                color: #fff;
                font-size: 1em;
            }
            .notifications__item {
                cursor: pointer;
            }
            
            .header__item_lang .header__body {
                width: 170px!important;
            }
            
            .swal2-content {
                font-size: 1rem!important;
                color: black!important;
            }

            
        
            
            
        </style>
     
     
<script>
    if (localStorage.getItem('darkMode') === "on") {
        $('.hideTrade1').removeClass("showTrade");
        applyDarkModeStyles();
    } else {
        $('.hideTrade2').removeClass("showTrade");
        applyLightModeStyles();
    }

    function applyDarkModeStyles() {
        // Create a style element
        var styleElement = document.createElement('style');
        // Add the CSS rules for dark mode
        styleElement.innerHTML = `
            .swal2-container.swal2-center > .swal2-popup {
                background-color: #121212 !important;
            }
            .swal2-html-container, .swal2-title {
                color: white !important;
            }
        `;
        // Append the style element to the document head
        document.head.appendChild(styleElement);
    }

    function applyLightModeStyles() {
        // Create a style element
        var styleElement = document.createElement('style');
        // Add the CSS rules for light mode
        styleElement.innerHTML = `
            .swal2-container.swal2-center > .swal2-popup {
                background-color: white !important;
            }
            .swal2-html-container, .swal2-title {
                color: black !important;
            }
        `;
        // Append the style element to the document head
        document.head.appendChild(styleElement);
    }
</script>


<script>
    // Check if 'darkMode' is in localStorage, and set default accordingly
    if (localStorage.getItem('darkMode') === null) {
        // 'darkMode' is not set, make dark the default
        document.body.classList.add("dark");

        // Additional initialization code for dark mode if needed

        document.addEventListener("DOMContentLoaded", function () {
            document.querySelector('.js-switch-theme input').checked = true;
        });
    } else {
        // 'darkMode' is set in localStorage, apply appropriate theme
        if (localStorage.getItem('darkMode') === "on") {
            document.body.classList.add("dark");
            
            document.addEventListener("DOMContentLoaded", function () {
                document.querySelector('.js-switch-theme input').checked = true;
            });
        } else {
            document.body.classList.remove("dark");
            
            // Additional initialization code for light mode if needed
        }
    }
</script>




<script>
    
    function withdrawController(url) {
    // Prevent default form submission
    event.preventDefault();

    Swal.fire({
        title: 'Please wait...',
        imageUrl: 'https://raw.githubusercontent.com/Codelessly/FlutterLoadingGIFs/master/packages/cupertino_activity_indicator.gif',
        imageAlt: 'Loader',
        showConfirmButton: false,
        allowOutsideClick: false,
        imageWidth: 40,
        imageHeight: 40,
         
    });

    // Serialize form data
    const formData = new FormData(document.querySelector('#formWithdraw'));

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': 'LcS5pBD5osSs2Pi2rOsCZNIVLw0lfVJ1KIlg9HC5', // Assuming you are using Blade templating
        },
        body: formData,
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        const message = data.message || 'Error processing API.';
        const withId = data.id;

        if (data.status_code === 200) {
            showCustomModal(message, withId);
        } else {
            showErrorModal(message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showErrorModal('Error processing request');
    });
}

function depositController(url) {
    // Prevent default form submission
    event.preventDefault();

    Swal.fire({
        title: 'Please wait...',
        imageUrl: 'https://raw.githubusercontent.com/Codelessly/FlutterLoadingGIFs/master/packages/cupertino_activity_indicator.gif',
        imageAlt: 'Loader',
        showConfirmButton: false,
        allowOutsideClick: false,
        imageWidth: 40,
        imageHeight: 40,
    });

    // Serialize form data
    const formData = new FormData(document.querySelector('#formDeposit'));

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': 'LcS5pBD5osSs2Pi2rOsCZNIVLw0lfVJ1KIlg9HC5',
        },
        body: formData,
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        const message = data.message || 'Error processing API.';
        const finalamo = data.finalamo;
        const curname = data.curname;
        const walletAddress = data.walletAddress;
        const transactionId = data.id;
        const usercur = data.usercur;

        if (data.status_code === 200) {
            Swal.fire({
                html: `<div class="col-md-12" style="padding: 10px!important"><div class="my-4"><div class="popup-content"><p class="">Your deposit order of <strong class="text-primary fw-bold" style="color: #3a64d1!important;"> ${message} ${usercur}</strong> has been placed.</p> <br>
                <p>Please send <strong class="text-primary fw-bold" style="color: #3a64d1!important;"> ${finalamo} ${curname}</strong> to the address below. The amount will appear in your account only after transaction approved.</p><div class="gaps-1x"></div>
                    <center><div class="pay-wallet-address pay-wallet-eth">
                        <br>
                        <h6 class="font-bold text-center " style="font-size: 1.1rem!important;">Payment to the following ${curname} Wallet Address</h6><br>
                        <div class="row guttar-1px guttar-vr-15px">
                            
                            <div class="col-12">
                                <div class="fake-class pl-sm-3">
                                    <p class="text-center text-sm-left "><p>Send Amount:</p><br class=" d-sm-none">
                                        <h5 class="text-primary fw-bold"><strong class="fw-bold" style="color: #3a64d1!important;">${finalamo} ${curname} <i class="ki-duotone ki-copy fs-6"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i> </strong><span class=" " id="copyBoardA"><span style="font-size:13px" class="copyTextA"></span></span></h5>
                                        
                                    
                                     
                               </p>
                                    <br>
                                    
                                    <a href="www.qr-code-generator.com/solutions/text-qr-code/" border="0" style="cursor:default" rel="nofollow"><img src="https://chart.googleapis.com/chart?cht=qr&chl=${walletAddress}&chs=180x180&choe=UTF-8&chld=L|2"></a>
                                    
                                    <br>
                                     <p class="text-center text-sm-left guttar-1px"><p>Wallet Address:</p></p>
                                    <div class="copy-wrap">
                        
                        <br>
                                
                                
                                <div class="popup__wrap">
    <div class="input-group">
        <input type="text" name="amount_withdraw" class="popup__input form-control form--control" id="copymoreURL" value="${walletAddress}" readonly>
        <button class="copyBoard1 input-group-text" style="background-color: #3a64d1; color: white;" onclick="copyWalletAddressToClipboard()"><i class="fa fa-copy" style="color: white;"></i></button>
    </div>
</div>

                                
                                
                                    
                                    
                                    </div>
                                                                                        </div>
                            </div>
                        </div>
                    </div> </center>
                             
                <div class="gaps-2x"></div>
               
                <div class="gaps-1x"></div>
               
                
               <div class="note note-danger note-plane">
                    <br><br>
                    <center><p><em class="fas fa-info-circle"></em> Kindly make sure to check that your are sending to above generated wallet address, to avoid loss of funds.</p></center>
                </div> 
            </div>
            
               
               
                                        
                                            </div>
            
                                        </div>`,
                confirmButtonText: 'Close',
                allowOutsideClick: false,
                confirmButtonColor: '#3a64d1',
                allowEscapeKey: false,
                showCancelButton: false,
                cancelButtonText: 'Cancel Transaction',
                cancelButtonColor: '#d33'
            }).then((result) => {
                if (result.isConfirmed) {
                    location.reload();
                } else {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: 'This will cancel the transaction!',
                        icon: 'warning',
                        showCancelButton: true,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        confirmButtonColor: '#3a64d1',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, cancel it!',
                        cancelButtonText: 'No, keep it'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            
                            const routeUrl = `cancel/:transactionId`.replace(':transactionId', transactionId);
                            
                            fetch(routeUrl, {
                                method: 'GET',
                                headers: {
                                    'X-CSRF-TOKEN': 'LcS5pBD5osSs2Pi2rOsCZNIVLw0lfVJ1KIlg9HC5',
                                    'Content-Type': 'application/json',
                                },
                            })
                            .then(response => {
                                if (response.ok) {
                                    return response.json();
                                } else {
                                    throw new Error('Transaction cancellation failed');
                                }
                            })
                            .then(data => {
                                if (data.status_code === 200) {
                                    Swal.fire({
                                        icon: 'success',
                                        text: 'Transaction Cancelled Successfully!',
                                        confirmButtonText: 'OK',
                                        confirmButtonColor: '#3a64d1',
                                        allowOutsideClick: false,
                                        allowEscapeKey: false,
                                    }).then((result) => {
                                        if (result.isConfirmed || result.isDismissed) {
                                            location.reload();
                                        }
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        text: 'Transaction Cancellation failed!',
                                        confirmButtonText: 'OK',
                                        confirmButtonColor: '#3a64d1',
                                        allowOutsideClick: true,
                                        allowEscapeKey: true,
                                    });
                                }
                            })
                            .catch(error => {
                                // Handle error response
                                Swal.fire({
                                    icon: 'error',
                                    text: 'Error Calling Api, Retry!',
                                    confirmButtonText: 'OK',
                                    confirmButtonColor: '#3a64d1',
                                    allowOutsideClick: true,
                                    allowEscapeKey: true,
                                });
                            });
                        }
                    });
                }
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: message,
                confirmButtonText: 'OK',
                confirmButtonColor: '#3a64d1',
                allowOutsideClick: true,
                allowEscapeKey: true,
            }).then((result) => {
                if (result.isConfirmed || result.isDismissed) {
                    // Handle error confirmation result
                }
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);

        let errorMessage = "An unexpected error occurred. Please try again.";

        if (error.message) {
            errorMessage = error.message;
        }

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: errorMessage,
            confirmButtonText: 'OK',
            confirmButtonColor: '#3a64d1',
            allowOutsideClick: true,
            allowEscapeKey: true,
        }).then((result) => {
            // Handle error confirmation result
            if (result.isConfirmed || result.isDismissed) {
                // Handle error confirmation result
            }
        });
    });
}

function copyWalletAddressToClipboard() {
    // Find the wallet address input element
    const walletAddressInput = document.getElementById('copymoreURL');

    walletAddressInput.select();
    walletAddressInput.setSelectionRange(0, 99999);

    /*For mobile devices*/
    document.execCommand("copy");

    // Provide visual feedback (you can use a library like Clipboard.js for a more modern approach)
    alert('Wallet Address Copied!');
}



function showCustomModal(message, withId) {
    Swal.fire({
        html: `
            <div class="col-md-12" style="padding: 10px!important">
                <div class="my-4">
                    <div class="popup-content">
                        <p style="font-size: 0.9rem;">Provide the below information and re-check the information before submitting. The withdrawal amount will be sent to the given information.</p>
                        <br>
                        <p style="font-size: 0.9rem;">So you've to ensure that the information is correct. Otherwise, the authority will not be responsible for any economic loss. The processing may take some time. Once the amount sends, the system's admin will approve the request.</p>
                        <div class="gaps-1x"></div>
                        <center>
                            <div class="pay-wallet-address pay-wallet-eth">
                                <br>
                                <div class="row guttar-1px guttar-vr-15px">
                                    <div class="col-12">
                                        <div class="fake-class pl-sm-3">
                                            <p class="text-center text-sm-left guttar-1px" style="font-size: 0.9rem;"><p>Please note, BULLCOPYTRADE will not be liable for any loss arising from YOU entering wrong withdrawal details</p></p>
                                            <div class="copy-wrap">
                                                <br>
                                                <div class="popup__wrap">
                                                    <form id="walletForm" autocomplete="off">
                                                        <label><strong>Your ${message} Wallet Address</strong></label>
                                                        <br>
                                                        <input type="text" step="any" name="wallet_address" class="popup__input form-control form--control" required>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </center>
                        <div class="gaps-2x"></div>
                        <div class="gaps-1x"></div>
                    </div>
                </div>
            </div>
        `,
        showCancelButton: false,
        confirmButtonText: 'Submit',
        allowOutsideClick: false,
        allowEscapeKey: false,
        preConfirm: () => {
            const walletAddress = document.querySelector('#walletForm [name="wallet_address"]').value;

            return new Promise((resolve, reject) => {
                if (walletAddress.trim() !== '') {
                    Swal.showLoading();

                    const routeUrl = `/user/withdraw/view-preview/:withId`.replace(':withId', withId);
                    console.log(routeUrl);
                    fetch(routeUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': 'LcS5pBD5osSs2Pi2rOsCZNIVLw0lfVJ1KIlg9HC5',
                        },
                        body: JSON.stringify({ wallet_address: walletAddress }),
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.status_code == 200) {
                            Swal.fire({
                                icon: 'success',
                                text: 'Withdraw successful, kindly wait for approval!',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#3a64d1',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                            }).then((result) => {
                                if (result.isConfirmed || result.isDismissed) {
                                       location.reload();
                                    }
                            });
                        } else {
                            showErrorModal(data.message);
                        }
                    })
                    .catch(error => {
                        reject('An unexpected error occurred. Please try again.');
                        console.error('Error:', error);
                    });
                } else {
                    reject('Please enter a valid wallet address');
                }
            });
        },
    })
    .then((result) => {
        if (result.isConfirmed || result.isDismissed) {
            location.reload();
        }
    });
}


function showErrorModal(errorMessage) {
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: errorMessage,
        confirmButtonText: 'OK',
        confirmButtonColor: '#3a64d1',
        allowOutsideClick: true,
        allowEscapeKey: true,
         
    });
}

function deleteController(deleteUrl) {
    Swal.fire({
        title: 'Please wait...',
        imageUrl: 'https://raw.githubusercontent.com/Codelessly/FlutterLoadingGIFs/master/packages/cupertino_activity_indicator.gif',
        imageAlt: 'Loader',
        showConfirmButton: false,
        allowOutsideClick: false,
        imageWidth: 40,
        imageHeight: 40,
         
    });


    fetch(deleteUrl, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': 'LcS5pBD5osSs2Pi2rOsCZNIVLw0lfVJ1KIlg9HC5',
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        
        if (data.status_code === 200) {
            
            
            
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: 'Avatar Deleted Successfully!',
                confirmButtonText: 'OK',
                confirmButtonColor: '#3a64d1',
                allowOutsideClick: false,
                allowEscapeKey: false,
                 
            }).then((result) => {
                if (result.isConfirmed || result.isDismissed) {
                   location.reload();
                }
            });
            
            
        } else {
           
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error Fetching API',
                showConfirmButton: true,
                allowOutsideClick: false,
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to delete Avatar',
        });
    });
}



function updateProfileController(url) {
    // Prevent default form submission
    event.preventDefault();

    Swal.fire({
        title: 'Updating...',
        imageUrl: 'https://raw.githubusercontent.com/Codelessly/FlutterLoadingGIFs/master/packages/cupertino_activity_indicator.gif',
        imageAlt: 'Loader',
        showConfirmButton: false,
        allowOutsideClick: false,
        imageWidth: 40,
        imageHeight: 40,
         
    });

    // Serialize form data
    const formData = new FormData(document.querySelector('#formProfile'));

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': 'LcS5pBD5osSs2Pi2rOsCZNIVLw0lfVJ1KIlg9HC5',
        },
        body: formData,
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    
    

    .then(data => {
         const message = data.message || 'Error processing API.';
        const amountText = message ? `${message}` : '';

        if (data.status_code === 200) {
            Swal.fire({
                text: 'Profile Updated Successfully!',
                confirmButtonText: 'Ok',
                confirmButtonColor: '#3a64d1',
                icon: 'success',
                allowOutsideClick: false,
                allowEscapeKey: false,
                 
            }).then((result) => {
                if (result.isConfirmed) {
                    location.reload();
                                        
                    }
                      });
                                
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: message,
                                    confirmButtonText: 'OK',
                                    confirmButtonColor: '#3a64d1',
                                    allowOutsideClick: true,
                                    allowEscapeKey: true,
                                     
                                }).then((result) => {
                                    if (result.isConfirmed || result.isDismissed) {
                                        // Handle error confirmation result
                                    }
                                });
                            }
                        })
                        .catch(error => {
                            // Handle fetch error
                            console.error('Error:', error);
                    
                         
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An unexpected error occurred. Please try again.',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#3a64d1',
                                allowOutsideClick: true,
                                allowEscapeKey: true,
                                 
                            }).then((result) => {
                                // Handle error confirmation result
                                if (result.isConfirmed || result.isDismissed) {
                                   
                                }
                            });
                        });
                    }

//Password Change Modal

function updatePasswordController(url) {
    // Prevent default form submission
    event.preventDefault();

    Swal.fire({
        title: 'Loading...',
        imageUrl: 'https://raw.githubusercontent.com/Codelessly/FlutterLoadingGIFs/master/packages/cupertino_activity_indicator.gif',
        imageAlt: 'Loader',
        showConfirmButton: false,
        allowOutsideClick: false,
        imageWidth: 40,
        imageHeight: 40,
         
    });

    // Serialize form data
    const formData = new FormData(document.querySelector('#formPassword'));

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': 'LcS5pBD5osSs2Pi2rOsCZNIVLw0lfVJ1KIlg9HC5',
        },
        body: formData,
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    

    .then(data => {
         const message = data.message || 'Error processing API.';
        const amountText = message ? `${message}` : '';

        if (data.status_code === 200) {
            Swal.fire({
                text: 'Password Updated Successfully!',
                confirmButtonColor: '#3a64d1',
                confirmButtonText: 'Ok',
                icon: 'success',
                allowOutsideClick: false,
                allowEscapeKey: false,
                 
            }).then((result) => {
                if (result.isConfirmed) {
                    location.reload();
                                        
                    }
                      });
                                
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: message,
                                    confirmButtonText: 'OK',
                                    confirmButtonColor: '#3a64d1',
                                    allowOutsideClick: true,
                                    allowEscapeKey: true,
                                     
                                }).then((result) => {
                                    if (result.isConfirmed || result.isDismissed) {
                                        // Handle error confirmation result
                                    }
                                });
                            }
                        })
                        .catch(error => {
                            // Handle fetch error
                            console.error('Error:', error);
                    
                         
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An unexpected error occurred. Please try again.',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#3a64d1',
                                allowOutsideClick: true,
                                allowEscapeKey: true,
                                 
                            }).then((result) => {
                                // Handle error confirmation result
                                if (result.isConfirmed || result.isDismissed) {
                                   
                                }
                            });
                        });
                    }
    
</script>



<script src="step/dassets/jquery.min.js.download"></script>
  <script src="step/dassets/bootstrap.min.js.download"></script>
  
  
    <style>
  .glyphicon-modal-window:before{content:"\e237"}
      .modal{position:fixed;top:0;right:0;bottom:0;left:0;z-index:1050;display:none;overflow:hidden;-webkit-overflow-scrolling:touch;outline:0}.modal.fade .modal-dialog{-webkit-transform:translate(0,-25%);-ms-transform:translate(0,-25%);-o-transform:translate(0,-25%);transform:translate(0,-25%);-webkit-transition:-webkit-transform .3s ease-out;-o-transition:-o-transform .3s ease-out;transition:-webkit-transform .3s ease-out;transition:transform .3s ease-out;transition:transform .3s ease-out,-webkit-transform .3s ease-out,-o-transform .3s ease-out}.modal.in .modal-dialog{-webkit-transform:translate(0,0);-ms-transform:translate(0,0);-o-transform:translate(0,0);transform:translate(0,0)}.modal-open .modal{overflow-x:hidden;overflow-y:auto}.modal-dialog{position:relative;width:auto;margin:10px}.modal-content{position:relative;background-color:#fff;background-clip:padding-box;border:1px solid #999;border:1px solid rgba(0,0,0,.2);border-radius:6px;-webkit-box-shadow:0 3px 9px rgba(0,0,0,.5);box-shadow:0 3px 9px rgba(0,0,0,.5);outline:0}.modal-backdrop{position:fixed;top:0;right:0;bottom:0;left:0;z-index:1040;background-color:#000}.modal-backdrop.fade{filter:alpha(opacity=0);opacity:0}.modal-backdrop.in{filter:alpha(opacity=50);opacity:.5}.modal-header{padding:15px;border-bottom:1px solid #e5e5e5}.modal-header .close{margin-top:-2px}.modal-title{margin:0;line-height:1.42857143}.modal-body{position:relative;padding:15px}.modal-footer{padding:15px;text-align:right;border-top:1px solid #e5e5e5}.modal-footer .btn+.btn{margin-bottom:0;margin-left:5px}.modal-footer .btn-group .btn+.btn{margin-left:-1px}.modal-footer .btn-block+.btn-block{margin-left:0}.modal-scrollbar-measure{position:absolute;top:-9999px;width:50px;height:50px;overflow:scroll}@media (min-width:768px){.modal-dialog{width:600px;margin:30px auto}.modal-content{-webkit-box-shadow:0 5px 15px rgba(0,0,0,.5);box-shadow:0 5px 15px rgba(0,0,0,.5)}.modal-sm{width:300px}}@media (min-width:992px){.modal-lg{width:900px}}.modal-footer:after,.modal-footer:before,.modal-header:after,.modal-header:before,.nav:after,.nav:before,.navbar-collapse:after,.navbar-collapse:before,.navbar-header:after,.navbar-header:before,.navbar:after,.navbar:before,.pager:after,.pager:before,.panel-body:after,.panel-body:before,.row:after,.row:before{display:table;content:" "}.btn-group-vertical>.btn-group:after,.btn-toolbar:after,.clearfix:after,.container-fluid:after,.container:after,.dl-horizontal dd:after,.form-horizontal .form-group:after,.modal-footer:after,.modal-header:after
  </style>

<style>
    .select2-search{
        display:none !important;
    }
    .select2-dropdown{
        width: 300px !important;
    }
    .card .card-body {
    padding: 2rem 1rem  !important;
    }
    
    .popup__field {
        padding-top: 0.5rem;
    }
    .popup__Xlabel {
        padding: 0.5rem;
    }
    
    body.dark .stepper-section {
        background: #242731;
    }
    
    body.dark .stepper-section.active {
        background: #242731;
    }
    
    body.dark .stepper-section.prev {
      background: #242731;
    }
    .stepper-section {
    display: none;
    padding: 32px;
    border-radius: 24px;
    background: #ffffff;
    }

    .stepper-section.active {
      display: block;
      animation: slideInRight 0.5s ease-in-out;
    padding: 32px;
    border-radius: 24px;
    background: #ffffff;
    }

    .stepper-section.prev {
      display: block;
      animation: slideInLeft 0.5s ease-in-out;
    padding: 32px;
    border-radius: 24px;
    background: #ffffff;
    }
    
    
    .btn__active {
        background: #3a64d1; 
        color: #ffffff; 
        cursor: pointer;
    }
    
    .btn__active:hover {
        background: rgb(0 0 0 / 0%); 
        border: 2px solid #3a64d1; 
        color: #3a64d1; cursor: pointer;
    }
    
    .prev_button {
        background: rgb(0 0 0 / 0%); 
        border: 2px solid #3a64d1; 
        color: #3a64d1; cursor: pointer;
    }
    
    .prev_button:hover {
        background: #3a64d1;
        color: #ffffff; cursor: pointer;
    }
    
    .start_btn {
        background: #3a64d1; 
        color: #ffffff; cursor: pointer;
    }
    
    .start_btn:hover {
        background: rgb(0 0 0 / 0%);
        color: #3a64d1; cursor: pointer;
        border: 2px solid #3a64d1;
    }
    
    .submit_btn {
        background: #3a64d1!important; 
        color: #ffffff
    }
    
    .submit_btn:hover {
        background: rgb(0 0 0 / 0%);; 
        color: #3a64d1; cursor: pointer;
        border: 2px solid #3a64d1;
    }
    
    
    input[type="button"]:disabled {
        opacity: 10%;
    }

    @keyframes slideInRight {
      from {
        transform: translateX(100%);
      }
      to {
        transform: translateX(0);
      }
    }

    @keyframes slideInLeft {
      from {
        transform: translateX(-100%);
      }
      to {
        transform: translateX(0);
      }
    }
    
    @media only screen and (max-width: 767px){
    .activity__wrap {
        min-height: 1vh;
    }
    }
    

.switch__box:before {
  width: 65px!important;
  height: 65px!important;
}

.switch_theme .switch__input:checked + .switch__in .switch__box:before {
    transform: translate(185px, -50%)!important;
    border-radius: 30px!important;
}

</style>
<div class="page">
      
      <div class="sidebar">
        <div class="sidebar__head"><a class="sidebar__logo" href="#"><center><img class="sidebar__pic sidebar__pic_light" 
        src="./assets/logo.png" alt="" width="70%"><img class="sidebar__pic sidebar__pic_dark" src="./assets/logo.png" alt="" width="70%"></center></a>
        <button class="sidebar__toggle"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
              <path d="M22 12H3" stroke="#11142d"></path>
              <g stroke="#808191">
                <path d="M22 4H13"></path>
                <path opacity=".301" d="M22 20H13"></path>
              </g>
              <path d="M7 7l-5 5 5 5" stroke="#11142d"></path>
            </svg></button><button class="sidebar__close"><div class="sidebar__icon"><svg class="icon icon-close"><use xlink:href="step/newBack/img/sprite.svg#icon-close"></use></svg></div></button></div>
        <div class="sidebar__body">
          <nav class="sidebar__nav">
              
            <a class="sidebar__item" href="#" data-toggle="modal" data-target="#unverifiedModal">
              <div class="sidebar__icon"><svg class="icon icon-home"><use xlink:href="step/newBack/img/sprite.svg#icon-home"></use></svg></div>
              <div class="sidebar__text">Home</div>
            </a>
            
            
              <a class="sidebar__item " href="logout.php">
              <div class="sidebar__icon"><svg class="icon icon-notification"><use xlink:href="step/newBack/img/sprite.svg#icon-arrow-down-square"></use></svg></div>
              <div class="sidebar__text">Logout</div>
            </a>
            
            </nav>
          <div class="sidebar__mail"><button class="sidebar__close"><svg class="icon icon-close">
                <use xlink:href="step/newBack/img/sprite.svg#icon-close"></use>
              </svg></button>
            <div class="sidebar__info">   </div>
          </div>
          <form class="sidebar__search"><input class="sidebar__input" type="text" placeholder="Search"><button class="sidebar__start"><svg class="icon icon-search">
                <use xlink:href="step/newBack/img/sprite.svg#icon-search"></use>
              </svg></button></form>
        </div>
        
         
      </div>

    
    <script src="step/dassets/jquery.treeView.js.download"></script>
<script src="step/dassets/jquery.treeView.js.download"></script>




      <div class="page__content">
        <style>

    .show__mobil:not(:last-child) {
    margin-bottom: 0px!important;
  }
    .show__mobil {
        cursor: pointer;
        margin: 0;
    }
    @media (min-width: 751px) {
        .show__mobil {
            display: none!important;
        }
    }

</style>




<div class="header">

          <form class="header__search"><input class="header__input" type="text" placeholder="Search"><button class="header__start"><svg class="icon icon-search">
                <use xlink:href="step/newBack/img/sprite.svg#icon-search"></use>
              </svg></button></form><a class="sidebar__logo" href="#">
                  </a><div class="show__mobil" style="padding: 0px!important; width: 150px;  margin: 0px!margin"><a class="sidebar__logo" href="#">
                  <img class="sidebar__pic sidebar__pic_light" src="./assets/logo.png" alt="">
                  <img class="sidebar__pic sidebar__pic_dark" src="./assets/logo.png" alt=""></a>
                  </div>
          <div class="header__group">
            <div class="header__item header__item_notifications">
                <button class="header__head">
                    <span class="counter">0</span>
                    <svg class="icon icon-notification">
                      <use xlink:href="step/newBack/img/sprite.svg#icon-notification"></use>
                    </svg>
                </button>
                
              <div class="header__body">
                <div class="header__notifications">
                
               <div style="padding-top: 2rem;">
                    <span>
                    <center>
                        <img src="step/dassets/empty.svg" width="50%">
                    </center>
                </span>
               </div>
      
   
             
                </div><a class="header__btn btn btn_blue btn_wide" href="#">....</a>
              </div>
            </div>
            <!--<div class="header__item header__item_download"><button class="header__head"><svg class="icon icon-arrow-down-square">-->
            <!--      <use xlink:href="step/newBack/img/sprite.svg#icon-arrow-down-square"></use>-->
            <!--    </svg></button>-->
            <!--  <div class="header__body">-->
            <!--    <div class="header__row">-->
            <!--      <div class="header__col">-->
            <!--        <div class="header__category">Downloads</div>-->
            <!--        <div class="header__downloads"><a class="header__download" href="#"><img src="step/newBack/img/app-store.svg" alt="" /></a><a class="header__download" href="#"><img src="step/newBack/img/google-play.svg" alt="" /></a></div>-->
            <!--      </div>-->
            <!--      <div class="header__col">-->
            <!--        <div class="header__category">Scan Code</div>-->
            <!--        <div class="header__code"><img src="step/newBack/img/qr-code.png" alt="" /></div>-->
            <!--      </div>-->
            <!--    </div>-->
            <!--  </div>-->
            <!--</div>-->
            <div class="header__item header__item_lang"><button class="header__head">Hi, <span style="text-transform: capitalize;">
            <?php echo $userDetail['username']; ?></span> <a class="header__user" href="#">
            <img src="step/dassets/default.jpeg" style="min-width: 10%!important;" alt="User Avatar">
            </a></button>
              <div class="header__body" style="padding: 15px;">
                      <a class="header__link" href="./logout"><span class="header__flag"><svg class="icon icon-notification"><use xlink:href="step/newBack/img/sprite.svg#icon-arrow-down-square"></use></svg></span> Logout</a>
            </div> </div>
          </div><button class="header__toggle"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
              <path d="M22 12H3" stroke="#11142d"></path>
              <g stroke="#808191">
                <path d="M22 4H13"></path>
                <path opacity=".301" d="M22 20H13"></path>
              </g>
              <path d="M7 7l-5 5 5 5" stroke="#11142d"></path>
            </svg></button>
        </div>
        
        





        
        
<div class="container anime ">
    <div class="modal-dialog" id="kt_modal_offer_a_deal" tabindex="-1" aria-modal="true" role="dialog" style="display: block;">
    <!--begin::Modal dialog-->
    <div class="modal-dialog-centered mw-1000px">
        <!--begin::Modal content-->
        <div class="wallets__wrapper" id="stepper">
            <!--begin::Modal header-->
            <div class="py-7 stepper-section active" id="section1">
                
            <div style="display: flex; align-items: center;">
                <h4 style="margin-right: 5px;">1</h4>
                <span>/8</span>
            </div>

                <img src="step/dassets/sit_icon.png" alt="<?php echo $userDetail['username']; ?>" loading="lazy">
                <center><h2>Personalise your experience</h2></center>
                <span class="btn__text">
                            We're going to ask you a few queations to get you through the account set up process, and suggest what strategy that fits you best.
                        </span>
                        
                        <div style="text-align: center; margin-top: 3rem;">
                                <input onclick="nextSection()" type="button" class="header__btn btn start_btn" value="Let&#39;s get Started">
                            </div>
                <!--end::Modal title-->

               
            </div>
            
        <form action="" method="POST" class="mx-auto mw-500px w-100 pt-15 pb-10" id="kt_modal_offer_a_deal_form" autocomplete="off">
        
            
            <div class="py-7 stepper-section" id="section2">
              <div style="display: flex; align-items: center;">
                <h4 style="margin-right: 5px;">2</h4>
                <span>/8</span>
              </div>
              <br>
              <center><h2>Have you invested in stock exchanges and Cryptocurrency before?</h2></center>
              <span class="btn__text">
                Have you delved into the dynamic arenas of stock exchanges and cryptocurrency, exploring popular stocks and digital assets, Whether you're a seasoned investor or an inquisitive novice.
              </span>
            
              <div class="popup__field" style="margin-top: 3rem;">
                <div class="popup__variants">
                  <label class="checkbox">
                    <input class="checkbox__input" type="checkbox" name="experience" value="Yes, I have experience with Stock Trading" onchange="updateNextButton()">
                    <span class="checkbox__in"><span class="checkbox__tick"></span>
                    <span class="checkbox__text">Yes, I have experience with Stock Trading</span></span>
                  </label>
            
                  <label class="checkbox">
                    <input class="checkbox__input" name="experience" type="checkbox" value="No, I have little experience with Stock Trading" onchange="updateNextButton()">
                    <span class="checkbox__in"><span class="checkbox__tick"></span>
                    <span class="checkbox__text">No, I have little experience with Stock Trading</span></span>
                  </label>
            
                  <label class="checkbox">
                    <input class="checkbox__input" name="experience" type="checkbox" value="Complete novice in Stock Trading" onchange="updateNextButton()">
                    <span class="checkbox__in"><span class="checkbox__tick"></span>
                    <span class="checkbox__text">Complete novice in Stock Trading</span></span>
                  </label>
                </div>
              </div>
            
               <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        var checkboxes = document.querySelectorAll('input[name="experience"]');
                
                        checkboxes.forEach(function (checkbox) {
                            checkbox.addEventListener('change', function () {
                                checkboxes.forEach(function (otherCheckbox) {
                                    if (otherCheckbox !== checkbox) {
                                        otherCheckbox.checked = false;
                                    }
                                });
                            });
                        });
                    });
                </script>
            
              <div style="text-align: center; margin-top: 3rem;">
                <input type="button" onclick="previousSection()" class="header__btn btn prev_button" value="Previous">
                <input type="button" onclick="nextSection()" class="header__btn btn btn__active" value="Next" id="nextBtn1" disabled="">
              </div>
            </div>
            
            <div class="py-7 stepper-section" id="section3">
            <div style="display: flex; align-items: center;">
                <h4 style="margin-right: 5px;">3</h4>
                <span>/8</span>
            </div>
            
            <br>
        
        <center>
            <div class="popup__field">
        <center><h2>Your Experience in Trading</h2></center>
               
               
               
               
               
                 <div class="row ">
        <div class="popup__field">
            <!--begin::Label-->
            <h3 class="popup__Xlabel">Level of Education</h3>
            <!--end::Label-->

            <!--begin::Input-->
          
              <select class="popup__input form-control form--control" name="levelofedu"  required="">
            <option style="color:black;" value="Professional Qualification">Professional Qualification </option>
            <option style="color:black;" value="University /College">University /College </option>
             <option style="color:black;" value="Secondary Education">Secondary Education </option>
              <option style="color:black;" value="Primary Education">Primary Education </option>
               <option style="color:black;" value="No Education">No Education </option>
            </select>
            
            
            
            <!--end::Input-->
        </div></div>
        
        
        
        
        
        
          <div class="row ">
        <div class="popup__field">
            <!--begin::Label-->
            <h3 class="popup__Xlabel">How many times have you engaged in trading over the past two years.</h3>
            <!--end::Label-->

            <!--begin::Input-->
          
              <select class="popup__input form-control form--control" name="notrading"  required="">
            <option style="color:black;" value="More than 40 ">More than 40  </option>
            <option style="color:black;" value="25 - 40">25 - 40 </option>
             <option style="color:black;" value="11 - 24 ">11 - 24 </option>
              <option style="color:black;" value="1 - 10 ">1 - 10 </option>
               <option style="color:black;" value="None">None </option>
            </select>
            
            
            
            <!--end::Input-->
        </div></div>
        
        
        
        
        
        
        
          <div class="row ">
        <div class="popup__field">
            <!--begin::Label-->
            <h3 class="popup__Xlabel">Over the past two years, what has been the total amount of your transactions in cryptocurrency.</h3>
            <!--end::Label-->

            <!--begin::Input-->
          
              <select class="popup__input form-control form--control" name="totaltrading"  required="">
            <option style="color:black;" value="Over $250,000">Over $250,000 </option>
            <option style="color:black;" value="$50,000 - $250,000">$50,000 - $250,000 </option>
             <option style="color:black;" value="$1,000 - $50,000">$1,000 - $50,000 </option>
              <option style="color:black;" value="Less than $1,000 ">Less than $1,000 </option>
               <option style="color:black;" value="None">None </option>
            </select>
            
            
            
            <!--end::Input-->
        </div></div>
        
        
               
        </div>
        </center>



            <div style="text-align: center; margin-top: 3rem;">
              <input type="button" onclick="previousSection()" class="header__btn btn prev_button" value="Previous">
              <input type="button" onclick="nextSection()" class="header__btn btn btn__active" value="Next">
            </div>


               
            </div>
            
            <div class="py-7 stepper-section" id="section4">
            <div style="display: flex; align-items: center;">
                <h4 style="margin-right: 5px;">4</h4>
                <span>/8</span>
            </div>
        
        
                <br>
                <center><h2>What's your primary goal with <?php echo $sitename; ?>?</h2></center>
                <span class="btn__text">
                          Why would you want to embark on a journey into the intricate landscapes of stock exchanges and cryptocurrency, navigating the realm of popular stocks and digital assets. 
                        </span>
                        
                   <div class="popup__field" style="margin-top: 3rem;">
                  <div class="popup__variants">
                    <label class="checkbox">
                      <input class="checkbox__input" value="Diversification & performance" type="checkbox" name="reason" onchange="updateNextButton()">
                      <span class="checkbox__in"><span class="checkbox__tick"></span>
                      <span class="checkbox__text"><b>Diversification & performance</b></span></span>
                    </label>
                    
                    
                    
                      <span class="btn__text">I'm interested in gaining access to alternative investments and diversifying outside just Personal Trading and bettering  my trading performance , in an effort to earn better long-term returns. </span>
                
                
                
                <br>
                    <label class="checkbox">
                      <input class="checkbox__input" value="Generate Consistent fixed income" name="reason" type="checkbox" onchange="updateNextButton()">
                      <span class="checkbox__in"><span class="checkbox__tick"></span>
                      <span class="checkbox__text"><b>Generate Consistent fixed income</b></span></span>
                    </label>
                    
                    
                     <span class="btn__text">I'm interested in investments that deliver lower-return but consistent fixed income distributions (often best for those who are retired). </span>
                
                
                <br>
                    <label class="checkbox">
                      <input class="checkbox__input" value="Access to venture capital and Building/managing Long term wealth" name="reason" type="checkbox" onchange="updateNextButton()">
                      <span class="checkbox__in"><span class="checkbox__tick"></span>
                      <span class="checkbox__text"><b>Access to venture capital and Building/managing Long term wealth</b> </span></span>
                    </label>
                    
                    <span class="btn__text">I'm primarily interested in venture capital and private tech companies, even though those investments are inherently less liquid and often more volatile and are long term investments options. </span>
                
                
                <br>
                    <label class="checkbox">
                      <input class="checkbox__input" name="reason" type="checkbox" onchange="updateNextButton()">
                      <span class="checkbox__in"><span class="checkbox__tick"></span>
                      <span class="checkbox__text"><b>Another Option</b></span></span>
                    </label>
                  </div>
                </div>


            <div style="text-align: center; margin-top: 3rem;">
              <input type="button" onclick="previousSection()" class="header__btn btn prev_button" value="Previous">
              <input type="button" onclick="nextSection()" class="header__btn btn btn__active" value="Next" id="nextBtn2" disabled="">
            </div>


               
            </div>
            
            
     
            <div class="py-7 stepper-section" id="section5">
            <div style="display: flex; align-items: center;">
                <h4 style="margin-right: 5px;">5</h4>
                <span>/8</span>
            </div>
                <br>
                <center><h2>Which asset classes Interest you the most?</h2></center>
                <span class="btn__text">
                          Chose one or more options
                        </span>
                        
                        <div class="popup__field" style="margin-top: 3rem;">
                        <div class="popup__variants">
                            <label class="checkbox">
                                <input class="checkbox__input" value="Stocks" type="checkbox" name="asset" onchange="updateNextButton()">
                                <span class="checkbox__in"><span class="checkbox__tick"></span>
                                <span class="checkbox__text">Stocks</span></span>
                            </label>
                            
                            <label class="checkbox">
                                <input class="checkbox__input" value="Cryptocurrency" name="asset" type="checkbox" onchange="updateNextButton()">
                                <span class="checkbox__in"><span class="checkbox__tick"></span>
                                <span class="checkbox__text">Cryptocurrency</span></span>
                            </label>
                            
                            <label class="checkbox">
                                <input class="checkbox__input" value="Venture Capital" name="asset" type="checkbox" onchange="updateNextButton()">
                                <span class="checkbox__in"><span class="checkbox__tick"></span>
                                <span class="checkbox__text">Venture Capital</span>
                            </span></label>
                            
                            <label class="checkbox">
                                <input class="checkbox__input" value="Real Estate" name="asset" type="checkbox" onchange="updateNextButton()">
                                <span class="checkbox__in"><span class="checkbox__tick"></span>
                                <span class="checkbox__text">Real Estate</span>
                            </span></label>
                        </div>
                    </div>
                    
                        
                        <div style="text-align: center; margin-top: 3rem;">
                            <input type="button" onclick="previousSection()" class="header__btn btn prev_button" value="Previous">
                            <input type="button" onclick="nextSection()" class="header__btn btn btn__active" value="Next" id="nextBtn3" disabled="">
                        </div>
                <!--end::Modal title-->

               
            </div>
            
            
            <div class="py-7 stepper-section" id="section6">
            <div style="display: flex; align-items: center;">
                <h4 style="margin-right: 5px;">6</h4>
                <span>/8</span>
            </div>
                <br>
                <center><h2>What account would you like to open?
</h2></center>
                <span class="btn__text">
                         Choose an account that meets your goals, and describe your trading goals.
                        </span>
                        
                        <div class="popup__field" style="margin-top: 3rem;">
                        <div class="popup__variants">
                            <label class="checkbox">
                                <input class="checkbox__input" value="Personal Account" type="checkbox" name="type" onchange="updateNextButton()">
                                <span class="checkbox__in"><span class="checkbox__tick"></span>
                                <span class="checkbox__text">Personal Account</span> 
                                
                                </span>
                                 
                            </label>
                            <span class="btn__text">A flexible trading/ investing account created to help you build long-term wealth.</span>
                        </div>
                            
                        <div class="popup__variants">
                            <label class="checkbox">
                                <input class="checkbox__input" value="Corporate (For Expert Traders)" type="checkbox" name="type" onchange="updateNextButton()">
                                <span class="checkbox__in"><span class="checkbox__tick"></span>
                                <span class="checkbox__text">Corporate (For Expert Traders)</span>
                                 
                                </span>
                                
                            </label>
                            <span class="btn__text">This account is the best for experts that trades with various company funds. it allows each company watch how you trade live.</span>
                        </div>
                    </div>
                    
                     <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        var checkboxesx = document.querySelectorAll('input[name="type"]');
                
                        checkboxesx.forEach(function (checkbox) {
                            checkbox.addEventListener('change', function () {
                                checkboxesx.forEach(function (otherCheckbox) {
                                    if (otherCheckbox !== checkbox) {
                                        otherCheckbox.checked = false;
                                    }
                                });
                            });
                        });
                    });
                </script>
                    
                        
                        <div style="text-align: center; margin-top: 3rem;">
                            <input type="button" onclick="previousSection()" class="header__btn btn prev_button" value="Previous">
                            <input type="button" onclick="nextSection()" class="header__btn btn btn__active" value="Next" id="nextBtn4" disabled="">
                        </div>
                <!--end::Modal title-->

               
            </div>
            
             <div class="py-7 stepper-section" id="section7">
            <div style="display: flex; align-items: center;">
                <h4 style="margin-right: 5px;">7</h4>
                <span>/8</span>
            </div>
                <br>
                <center><h2>Please Share Your Financial Information</h2></center>
                <span class="btn__text">
                        This information makes us to know you better and in order to give you the best.
                        </span>
                        
                       <div class="popup__field" style="margin-top: 3rem;">
                        <div class="popup__variants">
                           
                           
                           
                           
                           
                            <center>
            
               
               
               
               
                 <div class="row ">
        <div class="popup__field">
            <!--begin::Label-->
            <label class="popup__Xlabel">What Amount Are You Planning to Invest</label>
            <!--end::Label-->

            <!--begin::Input-->
          
             <input type="number" value="1000" class="popup__input form-control form--control" name="startingamount">
            
            
            
            <!--end::Input-->
        </div></div>
        
        
        
        
        
        
          <div class="row ">
        <div class="popup__field">
            <!--begin::Label-->
            <label class="popup__Xlabel">Do you have any financial alternative?.</label>
            <!--end::Label-->

            <!--begin::Input-->
          
               <select class="popup__input form-control form--control" name="alternativefin"  required="">
            <option style="color:black;" value="Pension">Pension </option>
            <option style="color:black;" value="Savings">Savings </option>
             <option style="color:black;" value="Property">Property  </option>
              <option style="color:black;" value="Funds">Funds </option>
               <option style="color:black;" value="None">None </option>
            </select>
            
            
            
            <!--end::Input-->
        </div></div>
        
        
        
        
        
        
        
          <div class="row ">
        <div class="popup__field">
            <!--begin::Label-->
            <label class="popup__Xlabel">Annual Income</label>
            <!--end::Label-->

            <!--begin::Input-->
          
              <select class="popup__input form-control form--control" name="annualincome"  required="">
            <option style="color:black;" value="More than 40 ">$0 - $14,999 </option>
            <option style="color:black;" value="25 - 40">$15,000 - $49,999 </option>
             <option style="color:black;" value="11 - 24 ">$50,000 - $99,999 </option>
              <option style="color:black;" value="1 - 10 ">$100,000 - $249,999 </option>
              
                 <option style="color:black;" value="1 - 10 ">$250,000 - $449,999 </option>
                 
                    <option style="color:black;" value="1 - 10 ">$450,000 - $999,999 </option>
                    
                       <option style="color:black;" value="1 - 10 ">$1,000,000 - $1,999,999 </option>
                    
               <option style="color:black;" value="None">$2,000,000+ </option>
            </select>
            
            
            
            <!--end::Input-->
        </div></div>
        
        
        
        
        
          <div class="row ">
        <div class="popup__field">
            <!--begin::Label-->
            <label class="popup__Xlabel">What is the source of your Initial deposit?</label>
            <!--end::Label-->

            <!--begin::Input-->
          
                <select class="popup__input form-control form--control" name="sourceofinitials"  required="">
            <option style="color:black;" value="Pension">Pension </option>
            <option style="color:black;" value="Savings">Savings </option>
             <option style="color:black;" value="Property">Property  </option>
              <option style="color:black;" value="Funds">Funds </option>
               <option style="color:black;" value="None">None </option>
            </select>
            
            
            
            <!--end::Input-->
        </div></div>
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
          <div class="row ">
        <div class="popup__field">
            <!--begin::Label-->
            <label class="popup__Xlabel">What is the source of your ongoing depsosit?</label>
            <!--end::Label-->

            <!--begin::Input-->
          
              <select class="popup__input form-control form--control" name="sourceofongoing"  required="">
            <option style="color:black;" value="Pension">Pension </option>
            <option style="color:black;" value="Savings">Savings </option>
             <option style="color:black;" value="Property">Property  </option>
              <option style="color:black;" value="Funds">Funds </option>
               <option style="color:black;" value="None">None </option>
            </select>
            
            
            
            <!--end::Input-->
        </div></div>
        
              
  <input class="checkbox__input" type="checkbox" checked name="manager" value="SERVER 3" onchange="updateNextButton()">
        </center>
                           
                        </div>
                    </div>
                                      
                                                            
                     <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        var checkboxes = document.querySelectorAll('input[name="manager"]');
                
                        checkboxes.forEach(function (checkbox) {
                            checkbox.addEventListener('change', function () {
                                checkboxes.forEach(function (otherCheckbox) {
                                    if (otherCheckbox !== checkbox) {
                                        otherCheckbox.checked = false;
                                    }
                                });
                            });
                        });
                    }); 
                </script>  
                    
                        
                        <div style="text-align: center; margin-top: 3rem;">
                            <input type="button" onclick="previousSection()" class="header__btn btn prev_button" value="Previous">
                            <input type="button" onclick="nextSection()" class="header__btn btn btn__active" value="Next" id="nextBtn5" disabled="">
                        </div>
                <!--end::Modal title-->

               
            </div>
            
            <div class="py-7 stepper-section" id="section8">
    <!--begin::Wrapper-->
    <div class="w-100" style="margin-top: 3rem;">
        <div style="display: flex; align-items: center;">
                <h4 style="margin-right: 5px;">8</h4>
                <span>/8</span>
            </div>

        <center><h2>Complete your Account Details</h2></center>
                <span class="btn__text">
                          Kindly set account and provide your informations below: 
                </span>
        <br>
        
        <div class="fv-row mb-8">
            <br>
            <!--begin::Label-->
            <label class="popup__label">Account Currency</label>
            <!--end::Label-->
            <div class="popup__field">
            <!--begin::Input-->
            <select class="popup__input form-control form--control" data-control="select2" data-placeholder="Select an option" name="currency" required="">
                <option></option>
                <option style="color:black;" value="USD" selected="">USD - United States Dollar</option>
                <option style="color:black;" value="CAD">CAD - Canadian Dollar</option>
                <option style="color:black;" value="EUR">EUR - Euro</option>
                <option style="color:black;" value="GBP">GBP - Pound Sterling</option>
                <option style="color:black;" value="AFN">AFN - Afghan Afghani</option>
                <option style="color:black;" value="AUD">AUD - Australian Dollar</option>
                <option style="color:black;" value="CNY">CNY - Chinese Yuan</option>
                
            </select>
            </div> 
                                                
            <!--end::Input-->
        </div>
        <!--end::Input group-->

        <!--begin::Input group-->
        <div class="row ">
        <div class="popup__field">
            <!--begin::Label-->
            <label class="popup__label">First Name</label>
            <!--end::Label-->
              <input type="hidden" name="_token" value="<?php echo $_SESSION['_token']; ?>">         <!--begin::Input-->
            <input type="text" class="popup__input form-control form--control" placeholder="Your first name" name="firstname" value="" required="">
            <!--end::Input-->
        </div>
        
        
        <div class="popup__field">
            <!--begin::Label-->
            <label class="popup__label">Last Name</label>
            <!--end::Label-->

            <!--begin::Input-->
            <input type="text" class="popup__input form-control form--control" placeholder="Your last name" name="lastname" value="" required="">
            <!--end::Input-->
        </div>
        <!--end::Input group-->
        </div>
        
        
        
        <div class="row ">
        <div class="popup__field">
            <!--begin::Label-->
            <label class="popup__label">Address</label>
            <!--end::Label-->

            <!--begin::Input-->
            <input type="text" class="popup__input form-control form--control" placeholder="Your address" name="address" value="" required="">
             <input type="hidden"  name="email" value="<?php echo $userDetail['email']; ?>" required="">
            <!--end::Input-->
        </div></div>
        
        <!--end::Input group-->
        

         <!--begin::Input group-->
        <div class="row mb-8">
        <div class="popup__field">
            <!--begin::Label-->
            <label class="popup__label">Gender</label>
            <!--end::Label-->

            <!--begin::Input-->
            <select class="popup__input form-control form--control" name="gender"  required="">
            <option style="color:black;" value="male">Male </option>
            <option style="color:black;" value="female">Female </option>
            </select>
            <!--end::Input-->
        </div>


        
        
         <!--begin::Input group-->
        <div class="row mb-8">
        <div class="popup__field">
            <!--begin::Label-->
            <label class="popup__label">State</label>
            <!--end::Label-->

            <!--begin::Input-->
            <input type="text" class="popup__input form-control form--control" placeholder="Your state" name="state" value="" required="">
            <!--end::Input-->
        </div>
        
        
        <div class="popup__field">
            <!--begin::Label-->
            <label class="popup__label">City</label>
            <!--end::Label-->

            <!--begin::Input-->
            <input type="text" class="popup__input form-control form--control" placeholder="Your city" name="city" value="" required="">
            <!--end::Input-->
        </div>
        
        <div class="popup__field">
            <!--begin::Label-->
            <label class="popup__label">Zip Code</label>
            <!--end::Label-->

            <!--begin::Input-->
            <input type="text" class="popup__input form-control form--control" placeholder="Your zipcode" name="zip" value="" required="">
            <!--end::Input-->
        </div>
        <!--end::Input group-->
        </div>

        <!--begin::Actions-->
        <div class="d-flex flex-stack">
            <!--<button type="button" class="btn btn-lg btn-light me-3" data-kt-element="details-previous">-->
            <!--    Go Back-->
            <!--</button>-->
            <br>
            
            <div style="text-align: center; margin-top: 3rem;">
                <input type="button" onclick="previousSection()" class="header__btn btn prev_button" value="Previous">
                                <input type="submit" class="header__btn btn submit_btn" value="Submit">
                            </div>
        </div>
        <!--end::Actions-->
    </div>
    <!--end::Wrapper-->
</div>
    
        </form>
                
        </div>
    </div>
</div>
</div>

</div>
</div>

 <div class="modal fade" id="unverifiedModal" role="dialog">
                    <div class="modal-dialog" style="padding: 40px 10px;">
                    
                      <!-- Modal content-->
                      <div class="wallets__wrapper">
                        <div class="modal-header">
                          <button class="sidebar__close"><div class="sidebar__icon" data-dismiss="modal"><svg class="icon icon-close"><use xlink:href="step/newBack/img/sprite.svg#icon-close"></use></svg></div></button>
                          
                        </div>
                        <div class="modal-body">
                          <div class="activity__wrap">
                              <span>Kindly complete your Profile!</span>
                        </div>
                        </div>
                        <div class="modal-footer">
                          <div type="button" class="btn__text" data-dismiss="modal">Close
                        </div>
                      </div>
                      
                    </div>
                  </div>
                  </div>


<script src="step/dassets/jquery-3.5.1.slim.min.js.download"></script>
<script src="step/dassets/popper.min.js.download"></script>
<script src="step/dassets/bootstrap.min(1).js.download"></script>

<script>
  let currentSection = 1;

  function showSection(section, isPrevious = false) {
    $('.stepper-section').removeClass('active prev');
    $(`#section${section}`).addClass(isPrevious ? 'prev' : 'active');
    updateNextButton();
  }

  function nextSection() {
    if (currentSection < 8) {
      currentSection++;
      showSection(currentSection);
    }
  }

  function previousSection() {
    if (currentSection > 1) {
      currentSection--;
      showSection(currentSection, true);
    }
  }

  function updateNextButton() {
    const checkboxes = document.querySelectorAll('input[name="experience"]');
    const checkboxes2 = document.querySelectorAll('input[name="reason"]');
    const checkboxes3 = document.querySelectorAll('input[name="asset"]');
    const checkboxes4 = document.querySelectorAll('input[name="type"]');
    const checkboxes5 = document.querySelectorAll('input[name="manager"]');
    
    const nextBtn1 = document.getElementById('nextBtn1');
    const nextBtn2 = document.getElementById('nextBtn2');
    const nextBtn3 = document.getElementById('nextBtn3');
    const nextBtn4 = document.getElementById('nextBtn4');
    const nextBtn5 = document.getElementById('nextBtn5');

    let anyCheckboxChecked1 = false;
    checkboxes.forEach(checkbox => {
      if (checkbox.checked) {
        anyCheckboxChecked1 = true;
      }
    });
    
    let anyCheckboxChecked2 = false;
    checkboxes2.forEach(checkbox => {
      if (checkbox.checked) {
        anyCheckboxChecked2 = true;
      }
    });
    
    let anyCheckboxChecked3 = false;
    checkboxes3.forEach(checkbox => {
      if (checkbox.checked) {
        anyCheckboxChecked3 = true;
      }
    });
    
    let anyCheckboxChecked4 = false;
    checkboxes4.forEach(checkbox => {
      if (checkbox.checked) {
        anyCheckboxChecked4 = true;
      }
    });
    
    
    let anyCheckboxChecked5 = false;
    checkboxes5.forEach(checkbox => {
      if (checkbox.checked) {
        anyCheckboxChecked5 = true;
      }
    });

    nextBtn1.disabled = !anyCheckboxChecked1;
    nextBtn2.disabled = !anyCheckboxChecked2;
    nextBtn3.disabled = !anyCheckboxChecked3;
    nextBtn4.disabled = !anyCheckboxChecked4;
    nextBtn5.disabled = !anyCheckboxChecked5;
  }

  // Initial setup
  showSection(currentSection);
</script>
    
    <script src="step/dassets/jquery.min(1).js.download"></script>
    <script src="step/dassets/svg4everybody.min.js.download"></script>
    <script src="step/dassets/owl.carousel.min.js.download"></script>
    <script src="step/dassets/apexcharts.min.js.download"></script></body></html>