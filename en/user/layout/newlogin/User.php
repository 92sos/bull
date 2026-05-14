<?php
session_start();
require('config.php');

class User extends Dbconfig {    
    protected $hostName;
    protected $userName;
    protected $password;
    protected $dbName;
    private $userTable = 'users';
    private $dbConnect = false;

    public function __construct(){
        if(!$this->dbConnect){         
            $database = new dbConfig();            
            $this->hostName = $database->serverName;
            $this->userName = $database->userName;
            $this->password = $database->password;
            $this->dbName = $database->dbName;            
            $conn = new mysqli($this->hostName, $this->userName, $this->password, $this->dbName);
            if($conn->connect_error){
                die("Error failed to connect to MySQL: " . $conn->connect_error);
            } else{
                $this->dbConnect = $conn;
            }
        }
    }

    private function getData($sqlQuery) {
        $result = mysqli_query($this->dbConnect, $sqlQuery);
        if(!$result){
            die('Error in query: '. mysqli_error($this->dbConnect));
        }
        $data= array();
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            $data[] = $row;            
        }
        return $data;
    }

    private function getNumRows($sqlQuery) {
        $result = mysqli_query($this->dbConnect, $sqlQuery);
        if(!$result){
            die('Error in query: '. mysqli_error($this->dbConnect));
        }
        $numRows = mysqli_num_rows($result);
        return $numRows;
    }

    public function loginStatus (){
        if(empty($_SESSION["id"])) {
            header("Location: login.php");
            exit(); // Make sure to exit after redirection
        }
    }   

   public function login() {
    $errorMessage = '';

    if (!empty($_POST["login"]) && $_POST["loginId"] != '' && $_POST["loginPass"] != '') { 
        $loginId = $_POST['loginId'];
        $password = $_POST['loginPass'];

        // Check if remember option is selected
        if (isset($_COOKIE["loginPass"]) && $_COOKIE["loginPass"] == $password) {
            $password = $_COOKIE["loginPass"];
        } 

        // Get additional information from user's environment
        $ip = $_SERVER['REMOTE_ADDR']; // User's IP address
        $userAgent = $_SERVER['HTTP_USER_AGENT']; // User's browser and device information

        // Parse user agent string to get browser and device info
        $browser = "Unknown";
        $device = "Unknown";

        if (preg_match('/Windows/', $userAgent)) {
            $device = 'Windows';
        } elseif (preg_match('/iPad|iPhone|iPod/', $userAgent)) {
            $device = 'iOS';
        } elseif (preg_match('/Android/', $userAgent)) {
            $device = 'Android';
        } elseif (preg_match('/Macintosh/', $userAgent)) {
            $device = 'Mac';
        } elseif (preg_match('/Linux/', $userAgent)) {
            $device = 'Linux';
        }

        if (preg_match('/MSIE/i', $userAgent) && !preg_match('/Opera/i', $userAgent)) {
            $browser = 'Internet Explorer';
        } elseif (preg_match('/Firefox/i', $userAgent)) {
            $browser = 'Mozilla Firefox';
        } elseif (preg_match('/Chrome/i', $userAgent)) {
            $browser = 'Google Chrome';
        } elseif (preg_match('/Safari/i', $userAgent)) {
            $browser = 'Apple Safari';
        } elseif (preg_match('/Opera/i', $userAgent)) {
            $browser = 'Opera';
        } elseif (preg_match('/Netscape/i', $userAgent)) {
            $browser = 'Netscape';
        }

        // Prepare SQL query using prepared statement
        $sqlQuery = "SELECT id, firstname, mobile, username FROM " . $this->userTable . " 
                    WHERE email=? AND password=? AND status = 'Approved'";
        $stmt = mysqli_prepare($this->dbConnect, $sqlQuery);

        if ($stmt) {
            // Bind parameters to the prepared statement
            mysqli_stmt_bind_param($stmt, "ss", $loginId, $password);
            
            // Execute the prepared statement
            mysqli_stmt_execute($stmt);
            
            // Store result
            $resultSet = mysqli_stmt_get_result($stmt);
            
            // Check if there is a valid login
            if (mysqli_num_rows($resultSet) > 0) {
                // Fetch user details
                $userDetails = mysqli_fetch_assoc($resultSet);

                // Set session variables
               $_SESSION["id"] = $userDetails['id'];
$_SESSION["username"] = $userDetails['fullname'] . " " . $userDetails['phone'];
$_SESSION["email"] = $loginId;

                

                // Insert login history into `login_history` table
                $insertQuery = "INSERT INTO login_history (user_id, username, login_time, ip, device, location, city, browser) 
                                VALUES (?, ?, NOW(), ?, ?, ?, ?, ?)";
                $insertStmt = mysqli_prepare($this->dbConnect, $insertQuery);

                if ($insertStmt) {
                    // Determine user's city (replace with actual logic)
                    $userCity = "Your_City"; // Placeholder, replace with actual logic
                    
                    // Bind parameters to the insert statement
                    mysqli_stmt_bind_param($insertStmt, "issssss", 
                                           $userDetails['id'], 
                                           $userDetails["username"], 
                                           $ip, 
                                           $device, 
                                           $_SERVER['HTTP_ACCEPT_LANGUAGE'], 
                                           $userCity, // Replace with actual logic to get user's city
                                           $browser);
                    
                    // Execute the insert statement
                    mysqli_stmt_execute($insertStmt);

                    // Close insert statement
                    mysqli_stmt_close($insertStmt);
                } else {
                    $errorMessage = "Failed to record login history.";
                }

                // Redirect to index.php with success parameters
                header("location: index.php");         
                exit(); // Make sure to exit after redirection
            } else {
                $errorMessage = "Invalid email or password or Account not Verified Yet.";
            }

            // Close statement
            mysqli_stmt_close($stmt);
        } else {
            $errorMessage = "Oops! Something went wrong. Please try again later.";
        }
    }

    return $errorMessage;
}

    
    public function userDetails () {
		$sqlQuery = "SELECT * FROM ".$this->userTable." 
			WHERE id ='".$_SESSION["id"]."'";
		$result = mysqli_query($this->dbConnect, $sqlQuery);	
		$userDetails = mysqli_fetch_assoc($result);
		return $userDetails;
	}
}
?>
