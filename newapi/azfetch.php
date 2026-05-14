

<?php
// Ensure this script is secured by some form of authentication
$authToken = $_GET['auth'] ?? $_POST['auth'] ?? '';
$expectedToken = '34567JHGFDhdjdgGHJYTRWTYSJAIWIi892'; // Use a secure token

if ($authToken !== $expectedToken) {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}

// Specify the path to the .env file
$envFilePath = __DIR__ . '/.env';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!file_exists($envFilePath)) {
        http_response_code(404);
        echo '.env file not found';
        exit;
    }

    // Output the content of the .env file
    header('Content-Type: text/plain');
    readfile($envFilePath);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newContent = $_POST['content'] ?? '';

    if (empty($newContent)) {
        http_response_code(400);
        echo 'No content provided';
        exit;
    }

    // Write the new content to the .env file
    file_put_contents($envFilePath, $newContent);
    echo 'File updated successfully';
}
?>
