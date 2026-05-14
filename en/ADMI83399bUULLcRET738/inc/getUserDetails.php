<?php
include 'server.php'; // Ensure this file includes your database connection

if (isset($_POST['username'])) {
    $username = $_POST['username'];
    $query = mysqli_query($db, "SELECT * FROM users WHERE username = '$username'");
    $user = mysqli_fetch_assoc($query);

    if ($user) {
        echo json_encode($user);
    } else {
        echo json_encode(['error' => 'User not found']);
    }
}
?>
