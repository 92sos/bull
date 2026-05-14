
<?php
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

function parseEnvContent($content) {
    $lines = explode(PHP_EOL, $content);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0 || empty(trim($line))) {
            continue;
        }
        list($name, $value) = explode('=', $line, 2);
        $_ENV[trim($name)] = trim($value);
    }
}

// Fetch the .env content from the remote subdomain
// try {
//     $remoteEnvContent = fetchRemoteEnv('https://https://%{HTTP_HOST}%/azfetch.php', '34567JHGFDhdjdgGHJYTRWTYSJAIWIi892');
//     parseEnvContent($remoteEnvContent);
// } catch (Exception $e) {
//     die($e->getMessage());
// }



try {
    $remoteUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/api/azfetch.php';
    $remoteEnvContent = fetchRemoteEnv($remoteUrl, '34567JHGFDhdjdgGHJYTRWTYSJAIWIi892');
    parseEnvContent($remoteEnvContent);
} catch (Exception $e) {
    die($e->getMessage());
}
?>
