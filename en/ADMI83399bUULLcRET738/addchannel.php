<?php
include_once 'inc/server.php'; // Include your database connection
 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['addchannel'])) {
    // Validate and sanitize input
    $name = htmlspecialchars(trim($_POST['name']));
    $username = htmlspecialchars(trim($_POST['Username']));
    $min_amount = filter_var($_POST['min_amount'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $invested_amount = filter_var($_POST['invested_amount'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $description = htmlspecialchars(trim($_POST['description']));
    $bio = htmlspecialchars(trim($_POST['bio']));
    $percentage = htmlspecialchars(trim($_POST['percentage']));
     $investors = htmlspecialchars(trim($_POST['investors']));
    $leverage = htmlspecialchars(trim($_POST['leverage']));
    $returns = htmlspecialchars(trim($_POST['returns']));
    $channel_id = htmlspecialchars(trim($_POST['channel_id']));
    

  



       // Validate and process the first image
    // $idfront = $_FILES['blog_image']['name'];
    // if (empty($idfront)) {
    //     $errors[] = "Front ID image is required.";
    // } else {
    //     $file_extension = pathinfo($idfront, PATHINFO_EXTENSION);
    //     if (!in_array(strtolower($file_extension), array("jpg", "jpeg", "png"))) {
    //         $errors[] = "Only JPG and PNG files are allowed for the front ID image.";
    //     } else {
    //         // Image file directory
    //         $target = "../user/KYC71992nEW/" . basename($idfront);
    //         if (!move_uploaded_file($_FILES['blog_image']['tmp_name'], $target)) {
    //             $errors[] = "Failed to upload front ID image. Please check file settings for your server.";
    //         }
    //     }
    // }









    // Handle profile image upload
    $upload_dir = '../user/assetsportfolio/';
    $file_name = basename($_FILES['profile_img']['name']);
    $target_file = $upload_dir . $file_name;
    $image_url = '';

    if (move_uploaded_file($_FILES['profile_img']['tmp_name'], $target_file)) {
        $image_url = $file_name; // Save the file path
    } else {
        echo "Error uploading the image.";
        exit;
    }

    // Prepare SQL statement
    $sql = "INSERT INTO copy_traders (channel_id, name, username, min_amount, total_invested, description, bio, fees, investors, leverage, returns, image) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $db->prepare($sql)) {
        // Bind parameters
        $stmt->bind_param(
            "sssdisssssss",
            $channel_id,
            $name,
            $username,
            $min_amount,
            $invested_amount,
            $description,
            $bio,
            $percentage,
            $investors,
            $leverage,
            $returns,
            $image_url
        );

        // Execute the statement
        if ($stmt->execute()) {
            echo "Channel successfully added! <a href=addchannel.php> click to add more </a>";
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





<?php include_once 'inc/head.php'; ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<!-- CONTAINER -->
<div class="app-content">
    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h4 class="page-title">Adding Channels</h4>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Add Channel</li>
        </ol>
    </div>
    <!-- PAGE-HEADER END -->

    <!-- ROW-1 OPEN -->
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Adding Channel Records</h3>
                    <br>
                </div>

                <h5 class="card-body">
                  Copy trading channels for cl. input carefully
                  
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
                                        <input type="text" name="name" class="form-control" id="display-email" >
                                    </div>


                                      <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Channel Username: </label>
                                        <input type="text" name="Username" class="form-control" id="display-email" >
                                    </div>
                                 


                                      <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Minimum Amount to Trade: </label>
                                        <input type="number" name="min_amount" placeholder="Minimum Amount (10000)"  class="form-control" id="display-wallet" >
                                    </div>



                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Invested Amount: </label>
                                        <input type="number" name="invested_amount"  placeholder="Invested Amount (6500000)"  class="form-control">
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">BIO <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="Description (Fractals Indicator)" name="description" required="">
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Contact Information <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="BIO" name="bio" required="">
                                    </div>


                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Percentage Fees  <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" placeholder="percentage % (6)" name="percentage">
                                    </div>


                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Investors  <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="investors (305)" name="investors">
                                    </div>


                                     <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Lervage  <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="Lervage (2.5)" name="leverage">
                                    </div>


                                    
                                    <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Returns  <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="returns (155%)" name="returns">
                                    </div>


                                     <div class="form-group col-md-12">
                                        <label class="font-weight-bold">CHANNEL ID <span class="text-danger">*</span></label>

                                         <?php 
                                        $rate = '0123456789787833';
                                        $rate = str_shuffle($rate);
                                        $rate = substr($rate, 0, 8);
                                        ?>
                                        
                                        <input type="text" class="form-control" value="<?php echo $rate; ?>" name="channel_id">
                                    </div>


                                     <div class="form-group col-md-12">
                                        <label class="font-weight-bold">Profile Image  <span class="text-danger">*</span></label>
                                          <input type="file"  class="form-control form-sm" name="profile_img"  required="">
                 
                                        
                                    </div>



                                   

                                   
                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="form-row">
                                    <div class="form-group col-md-12 text-center">
                                        <button type="submit" name="addchannel" class="btn btn-primary">Add Channel</button>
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
