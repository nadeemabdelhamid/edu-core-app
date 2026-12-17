<?php

require_once __DIR__ . '/config/local-api.php';

try {
    $result = callLocalAPI();

    echo '<pre>';
    print_r($result);
    echo '</pre>';

} catch (Throwable $e) {
    http_response_code(500);

    echo 'Connection error: ' .
         htmlspecialchars($e->getMessage());
}
