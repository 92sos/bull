
<?php 

include_once( 'inc/head.php');


$id=$_GET['id'];

    
      
//session_start();

// Redirect to login if not authenticated
// if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
//     header('Location: login.php');
//     exit;
// }

// Define the secondary password
define('SECONDARY_PASSWORD', 'BCC43');

function fetchRemoteEnv($url, $authToken) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url . '?auth=' . urlencode($authToken));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $output = curl_exec($ch);
    curl_close($ch);

    if ($output === false) {
        throw new Exception("Failed to fetch .env file from remote");
    }

    return $output;
}

function updateRemoteEnv($url, $authToken, $content) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['auth' => $authToken, 'content' => $content]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $output = curl_exec($ch);
    curl_close($ch);

    if ($output === false) {
        throw new Exception("Failed to update .env file on remote");
    }

    return $output;
}


 $remoteUrl = 'https://' . $_SERVER['HTTP_HOST'] . '/api/azfetch.php';
$envUrl = $remoteUrl;
$authToken = '34567JHGFDhdjdgGHJYTRWTYSJAIWIi892';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $secondaryPassword = $_POST['secondary_password'] ?? '';

    if ($secondaryPassword === SECONDARY_PASSWORD) {
        try {
            $newContent = $_POST['content'];
            $response = updateRemoteEnv($envUrl, $authToken, $newContent);
            $message = "Success: $response";
        } catch (Exception $e) {
            $message = "Error: " . $e->getMessage();
        }
    } else {
        $message = "Error: Incorrect secondary password.";
    }
}

try {
    $envContent = fetchRemoteEnv($envUrl, $authToken);
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>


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
                                    



                <div class="modal-content">
                <div class="modal-close-area modal-close-df">
                <a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>
                </div>
                <div class="modal-body">
                <div class="modal-login-form-inner">

                <div class="row">
                <div class="col-lg-12">
                <div class="basic-login-inner modal-basic-inner">
                <h3>Update your website official bitcoin wallet address as means of payment on user's dashboard.</h3>
                <p>Note: Any wallet address inserted here for payments is at owners risk, please do make sure, your bitcoin wallet is correct.</p>
          
            
            
            
   
    <h1>Edit .env File</h1>
   
    <?php if (isset($message)) : ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>
    <form action="" method="post">
        <textarea name="content" class="form-control" rows="20" cols="100"><?php echo htmlspecialchars($envContent); ?></textarea><br><br>
        <label for="secondary_password">Secondary Password:</label>
        <input type="password" id="secondary_password" name="secondary_password" required><br><br>
        <input class="btn btn-primary form-control" type="submit" value="Save">
    </form>
</body>
</html>


                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                               


</div>
                        <?php include( 'inc/footer.php'); ?>