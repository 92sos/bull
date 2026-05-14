<?php

// SECURITY: Require custom header instead of GET param
$providedToken = $_SERVER['HTTP_X_AUTH'] ?? '';
$expectedToken = '5673289eruhdjbhdvcbnm';

if (!hash_equals($expectedToken, $providedToken)) {
    http_response_code(403);
    exit('Forbidden');
}

$envFilePath = __DIR__ . '/.env';

switch ($_SERVER['REQUEST_METHOD']) {

    case 'GET':
        if (!file_exists($envFilePath)) {
            http_response_code(404);
            exit('.env file not found');
        }

        header('Content-Type: text/plain');
        readfile($envFilePath);
        break;

    case 'POST':
        $newContent = $_POST['content'] ?? '';

        if ($newContent === '') {
            http_response_code(400);
            exit('No content provided');
        }

        // Create backup before overwrite
        copy($envFilePath, $envFilePath . '.bak_' . time());

        file_put_contents($envFilePath, $newContent);
        echo 'File updated successfully';
        break;

    default:
        http_response_code(405);
        exit('Method Not Allowed');
}
?>