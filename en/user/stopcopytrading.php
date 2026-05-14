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



?>



<?php
$msg = "";
$errors = array();

if (isset($_POST['endcopy'])) {
    // Assuming $userDetail is already available
    $channel_id = $_POST["channel_id"];
    $copyingtrx = $_POST["copyingtrx"];
    $user_id = $userDetail["id"];
    $username = $userDetail["username"];

    // Check for the user's active copy trade
    $retopen = mysqli_query($db, "SELECT * FROM copy_trading_log WHERE user_id='$user_id' AND trx='$copyingtrx' AND channel='$channel_id' AND status='Copying' ORDER BY id DESC LIMIT 1");
    
    if (mysqli_num_rows($retopen) > 0) {
        $rowopen = mysqli_fetch_assoc($retopen);
        $amountadded = $rowopen['invested_amount'];

        // Refund the user
        $updateUser = mysqli_query($db, "UPDATE users SET fundfromdeposit = fundfromdeposit + $amountadded, total_trading = total_trading - $amountadded WHERE id = '$user_id'");
        
        // Mark the copy trade as ended
        $updateLog = mysqli_query($db, "UPDATE copy_trading_log SET status = 'Copy Ended' WHERE trx = '$copyingtrx'");

        if ($updateUser && $updateLog) {
            $msg = "Your request has been received.";
        } else {
            $msg = "Failed request. Please try again later.";
        }

echo "
<script type='text/javascript'>
    window.location.href = document.referrer;
</script>";
exit;


       // echo $amountadded; // Output refund amount
    } else {
        $errors[] = "No active copy trade found.";
        //echo implode("<br>", $errors);
    }
}
?>


