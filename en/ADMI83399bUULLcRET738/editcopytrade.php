

<?php include_once 'inc/head.php'; 

$trx=$_GET['id'];
$sql="SELECT * FROM copy_traders WHERE id='$trx'";
$query=mysqli_query($user->db, $sql);
$row = mysqli_fetch_array($query);
 

?>


<?php
include_once 'inc/server.php'; // Include your database connection

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['updatechannel'])) {
    // Validate and sanitize input
    $name = htmlspecialchars(trim($_POST['name']));
    $username = htmlspecialchars(trim($_POST['Username']));
    $min_amount = filter_var($_POST['min_amount'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $total_invested = filter_var($_POST['total_invested'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $description = htmlspecialchars(trim($_POST['description']));
    $bio = htmlspecialchars(trim($_POST['bio']));
    $fees = htmlspecialchars(trim($_POST['fees']));
    $investors = htmlspecialchars(trim($_POST['investors']));
    $leverage = htmlspecialchars(trim($_POST['leverage']));
    $returns = htmlspecialchars(trim($_POST['returns']));
    $channel_id = htmlspecialchars(trim($_POST['channel_id']));

    // Prepare SQL statement for updating
    $sql = "UPDATE copy_traders 
            SET 
                name = ?, 
                username = ?, 
                min_amount = ?, 
                total_invested = ?, 
                description = ?, 
                bio = ?, 
                fees = ?, 
                investors = ?, 
                leverage = ?, 
                returns = ? 
            WHERE channel_id = ?";

    if ($stmt = $db->prepare($sql)) {
        // Bind parameters
        $stmt->bind_param(
            "ssdisssssss",
            $name,
            $username,
            $min_amount,
            $total_invested,
            $description,
            $bio,
            $fees,
            $investors,
            $leverage,
            $returns,
            $channel_id
        );

        // Execute the statement
        if ($stmt->execute()) {
            echo "Channel successfully updated! <a href=editcopytrade.php>Click to update more</a>";
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "Error preparing the query: " . $db->error;
    }

    // Close the database connection
    $db->close();
}
?>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<!-- CONTAINER -->
<div class="app-content">
    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h4 class="page-title">Updating Channels</h4>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Updating Channel</li>
        </ol>
    </div>
    <!-- PAGE-HEADER END -->

    <!-- ROW-1 OPEN -->
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Updating Channel Records</h3>
                    <br>
                </div>

                <h5 class="card-body">
                  Copy trading channels for cl. input carefully

                  <b> after updating and it not reflecting, please refresh your page.
                  
                      </h5>

                <div class="card-body">
                    <ul class="list-group">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="card-body">
                                <div class="form-row">
                                  

                                    <!-- Hidden fields to store email, user_id, and username -->
                                  
                                    <!-- Display hidden field values for demonstration -->
                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Channel Name: </label>
                                        <input type="text" name="name" value="<?php echo $row['name'] ?>" class="form-control" id="display-email" >
                                    </div>


                                      <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Channel Username: </label>
                                        <input type="text" name="Username" value="<?php echo $row['username'] ?>" class="form-control" id="display-email" >
                                    </div>
                                 


                                      <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Minimum Amount to Trade: </label>
                                        <input type="number" name="min_amount" value="<?php echo $row['min_amount'] ?>"  class="form-control" id="display-wallet" >
                                    </div>



                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Invested Amount: </label>
                                        <input type="number" name="total_invested"  value="<?php echo $row['total_invested'] ?>"  class="form-control">
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">BIO <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" value="<?php echo $row['description'] ?>" name="description" required="">
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Contact Information <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" value="<?php echo $row['bio'] ?>" name="bio" required="">
                                    </div>


                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Percentage Fees  <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" value="<?php echo $row['fees'] ?>" name="fees">
                                    </div>


                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Investors  <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" value="<?php echo $row['investors'] ?>" name="investors">
                                    </div>


                                     <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Leverage  <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" value="<?php echo $row['leverage'] ?>" name="leverage">
                                    </div>


                                    
                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Returns  <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" value="<?php echo $row['returns'] ?>" name="returns">
                                    </div>


                                     <div class="form-group col-md-12">
                                        <label class="font-weight-bold">CHANNEL ID <span class="text-danger">*</span></label>

                                      
                                        <input type="text" class="form-control" value="<?php echo $row['channel_id'] ?>" name="channel_id">
                                    </div>


                                   


                                   

                                   
                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="form-row">
                                    <div class="form-group col-md-12 text-center">
                                        <button type="submit" name="updatechannel" class="btn btn-primary">Update Channel</button>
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
