
<?php

function callLocalAPI(): array
{
    $url = getenv('LOCAL_API_URL');

    if (!$url) {
        throw new RuntimeException('API URL missing');
    }

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Accept: application/json'
        ],
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 30
    ]);

    $response = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($response === false) {
        $error = curl_error($ch);
        curl_close($ch);
        throw new RuntimeException($error);
    }

    curl_close($ch);

    if ($status !== 200) {
        throw new RuntimeException(
            'Local API returned HTTP ' . $status
        );
    }

    return json_decode($response, true, 512, JSON_THROW_ON_ERROR);
}
