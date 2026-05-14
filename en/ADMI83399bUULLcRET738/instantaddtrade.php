<?php 
include_once 'inc/server.php';

if (isset($_POST['addtrade'])) {
include_once 'inc/server.php';
$addamount = $db->real_escape_string($_POST['addamount']);
$wallet = $db->real_escape_string($_POST['wallet']);
$username = $db->real_escape_string($_POST['username']);
$rate = $db->real_escape_string($_POST['rate']);
$option = $db->real_escape_string($_POST['option']);
$date = $db->real_escape_string($_POST['date']);
$maturitydate = $db->real_escape_string($_POST['maturitydate']);
$percentage = $db->real_escape_string($_POST['percentage']);
$status = $db->real_escape_string($_POST['status']);
$channel_id = $db->real_escape_string($_POST['channel_id']);
$minRange = $db->real_escape_string($_POST['minRange']);
$maxRange = $db->real_escape_string($_POST['maxRange']);


$user_id = $db->real_escape_string($_POST['user_id']);
$email = $db->real_escape_string($_POST['email']);



$addamount = trim($_POST['addamount']);
$wallet = trim($_POST['wallet']);
$username = trim($_POST['username']);
$rate = trim($_POST['rate']);
$option = trim($_POST['option']);
$date = trim($_POST['date']);
$maturitydate = trim($_POST['maturitydate']);
$percentage = trim($_POST['percentage']);
$status = trim($_POST['status']);
$channel_id = trim($_POST['channel_id']);

$minRange = trim($_POST['minRange']);
$maxRange = trim($_POST['maxRange']);




// if ($wallet + 0.001 < $addamount ) {
    
//      echo "
//     <script type='text/javascript'>
//     alert('Insufficent Balance ');
//     </script>"; 

//  echo "
// <script type='text/javascript'>
//     window.location.href = 'instantaddtrade.php';
// </script>"; 

// die();
// exit();



//   else{
     
   
//     echo 'okay';
//  } 
    
// }


 
$tradelog = '0123456789787833';
$tradelog = str_shuffle($tradelog);
$tradelog = substr($tradelog, 0, 10);


 if ($status == "Won") {


    $db->query("INSERT INTO tradelogcl (user_id, email, username, amount, rate, options, trade_status,  date, maturitydate, percentage, trade_trx, channel_id)
    VALUES ('$user_id', '$email', '$username', '$addamount', '$rate', '$option',  '$status', '$date', '$maturitydate', '$percentage', '$tradelog', '$channel_id');
");

//UPDATE users  SET interest_wallet = $addamount + ($addamount * ($percentage / 100)) + interest_wallet WHERE username = '$username'

     $db->query("UPDATE users  SET interest_wallet = interest_wallet + $addamount, current_trading = current_trading + $addamount WHERE username = '$username' ");
   
     echo "
    <script type='text/javascript'>
    alert('Trade Won');
    </script>"; 

    echo "Done";
    }
    




     else if ($status == "Lost") {

   
         $db->query("INSERT INTO tradelogcl (user_id, email, username, amount, rate, options, trade_status,  date, maturitydate, percentage, trade_trx, channel_id)
    VALUES ('$user_id', '$email', '$username', '$addamount', '$rate', '$option',  '$status', '$date', '$maturitydate', '$percentage', '$tradelog', '$channel_id');
");

     $db->query("UPDATE users  SET interest_wallet = interest_wallet - $addamount, current_trading = current_trading - $addamount  WHERE username = '$username' ");
   
   
   
    echo "
    <script type='text/javascript'>
    alert('Trade Lost ');
    </script>"; 
    } 
    
    
    
    
    
    
    
      else if ($status == "On Going") {

     
      $db->query("INSERT INTO tradelogcl (user_id, email, username, amount, rate, options, trade_status,  date, maturitydate, percentage, trade_trx, channel_id, minRange, maxRange)
    VALUES ('$user_id', '$email', '$username', '$addamount', '$rate', '$option',  '$status', '$date', '$maturitydate', '$percentage', '$tradelog', '$channel_id', '$minRange', '$maxRange');
");

    //  $db->query("UPDATE users  SET interest_wallet = interest_wallet - $addamount WHERE username = '$username' ");
   
   
   
    echo "
    <script type='text/javascript'>
    alert('Trade Ongoing ');
    </script>"; 
    } 
    
    
    
    
    // echo "Done";

    else {

    echo "Not Done";
}
    

   

  
    }


?>

<?php include_once 'inc/head.php'; ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<!-- CONTAINER -->
<div class="app-content">
    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h4 class="page-title">Adding Trade to Users</h4>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add Trade</li>
        </ol>
    </div>
    <!-- PAGE-HEADER END -->

    <!-- ROW-1 OPEN -->
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Adding Trade Records</h3>
                    <br>
                </div>

                <h5 class="card-body">
                    Note: It will look like they were the one that traded it them self (NOTE: Rate and Product ID will be added automatically and amount will be deducted from their Main wallet) If it is a won trade, it will enter their Profit Balance
                </h5>

                <div class="card-body">
                    <ul class="list-group">
                        <form action="" method="POST">
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Select the User you want to trade for <span class="text-danger">*</span></label>
                                        <select name="username" id="username-select" class="form-control">
                                            <option value="null">Select Username</option>
                                            <?php
                                            $ret = mysqli_query($db, "SELECT * FROM users ORDER BY id DESC LIMIT 2000");
                                            $num = mysqli_num_rows($ret);
                                            if ($num > 0) {
                                                while ($row = mysqli_fetch_array($ret)) {
                                            ?>
                                                    <option value="<?php echo $row['username']; ?>">
                                                        (<?php echo $row['username']; ?>) <?php echo $row['firstname']; ?> <?php echo $row['lastname']; ?>
                                                    </option>
                                            <?php
                                                }
                                            } else {
                                            ?>
                                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                                    <strong>Notice!</strong> No Record found
                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                        <span aria-hidden="true">×</span>
                                                    </button>
                                                </div>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <!-- Hidden fields to store email, user_id, and username -->
                                    <input type="hidden" id="user-email" name="user-email">
                                    <input type="hidden" id="user-id" name="user-id">
                                     <input type="hidden" id="wallet" name="wallet">
                                    <input type="hidden" id="user-username" name="user-username">

                                    <!-- Display hidden field values for demonstration -->
                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Email: </label>
                                        <input type="text" name="email" class="form-control" id="display-email" readonly>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">User ID: </label>
                                        <input type="text" name="user_id" class="form-control" id="display-user-id" readonly>
                                    </div>


<hr>


                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Select the Channel you want to trade under this account <span class="text-danger">*</span></label>
                                        <select name="channel_id" id="channel_id-select" class="form-control">
                                            <option value="null">Select Channel</option>
                                            <?php
                                            $ret = mysqli_query($db, "SELECT * FROM copy_traders ORDER BY id DESC LIMIT 2000");
                                            $num = mysqli_num_rows($ret);
                                            if ($num > 0) {
                                                while ($row = mysqli_fetch_array($ret)) {
                                            ?>
                                                    <option value="<?php echo $row['channel_id']; ?>">
                                                        <?php echo $row['name']; ?> - <?php echo $row['username']; ?> 
                                                    </option>
                                            <?php
                                                }
                                            } else {
                                            ?>
                                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                                    <strong>Notice!</strong> No Record found
                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                        <span aria-hidden="true">×</span>
                                                    </button>
                                                </div>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    

                                      <!--<div class="form-group col-md-12">-->
                                      <!--  <label class="font-weight-bold">Available amount to Trade: </label>-->
                                        <input type="hidden" name="wallet" class="form-control" id="display-wallet" readonly>
                                    <!--</div>-->



                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Username: </label>
                                        <input type="text" name="usernamez" class="form-control" id="display-username" readonly>
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Expected PnL <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" class="form-control" placeholder="Amount" name="addamount" required="">
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Option Trade / Execution <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="Execution (EUR/USD)" name="option" required="">
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Trading ID <span class="text-danger">*</span></label>
                                        <?php 
                                        $rate = '0123456789787833';
                                        $rate = str_shuffle($rate);
                                        $rate = substr($rate, 0, 4);
                                        ?>
                                        <input type="text" class="form-control" placeholder="<?php echo $rate; ?>" value="<?php echo $rate; ?>" name="rate" >
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">START Date <span class="text-danger">*</span></label>
                                        <input type="datetime-local" class="form-control" placeholder="Date" name="date" required="">
                                    </div>



<hr>
For Pepertual Trading
<hr>
                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">NOTE: END Date <span class="text-danger">*</span></label>
                                        <input type="datetime-local" class="form-control" placeholder="Date" name="maturitydate">
                                    </div>

                                    <!--<div class="form-group col-md-12">-->
                                    <!--    <label class="font-weight-bold">Percentage in after trade <span class="text-danger">*</span></label>-->
                                        <input type="hidden" class="form-control" placeholder="percentage" value="1" name="percentage">
                                    <!--</div>-->

                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Min Value <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="Min Value" value="" name="minRange">
                                    </div>
                                    
                                    
                                     <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Max Value <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="Max Value" value="" name="maxRange">
                                    </div>













<hr>
                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Trade Status <span class="text-danger">*</span></label>
                                        <select name="status" class="form-control">
                                            <option value="Won">Win</option>
                                            <option value="Lost">Lost</option>
                                            <option value="On Going">On Going Till Maturity Date</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="form-row">
                                    <div class="form-group col-md-12 text-center">
                                        <button type="submit" name="addtrade" class="btn btn-primary">Add Instant Trades</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </ul>
                </div>
            </div>
        </div><!-- COL END -->
    </div>
    <!-- ROW-5 CLOSED -->
</div>
<!-- CONTAINER CLOSED -->

<script>
    $(document).ready(function() {
        $('#username-select').change(function() {
            var username = $(this).val();
            if (username != 'null') {
                $.ajax({
                    type: 'POST',
                    url: 'inc/getUserDetails.php',
                    data: { username: username },
                    dataType: 'json',
                    success: function(response) {
                        if (response.error) {
                            alert(response.error);
                        } else {
                            $('#user-email').val(response.email);
                            $('#user-id').val(response.id);
                             $('#wallet').val(response.interest_wallet);
                            $('#user-username').val(response.username);

                            // Display the values for demonstration purposes
                            $('#display-email').val(response.email);
                            $('#display-user-id').val(response.id);
                             $('#display-wallet').val(response.interest_wallet);
                            $('#display-username').val(response.username);
                        }
                    }
                });
            } else {
                $('#user-email').val('');
                $('#user-id').val('');
                $('#wallet').val('');
                $('#user-username').val('');

                // Clear the displayed values
                $('#display-email').val('');
                $('#display-user-id').val('');
                $('#display-wallet').val('');
                $('#display-username').val('');
            }
        });
    });
</script>

<?php include_once 'inc/footer.php'; ?>
