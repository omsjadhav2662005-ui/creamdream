<?php
/**
 * Cream-Dream Admin - Configuration
 * Point API_BASE to your Node.js backend (e.g. from XAMPP use http://localhost:5000/api)
 */
define('API_BASE', 'http://localhost:5000/api');

function api_get($path) {
    $url = API_BASE . $path;
    $ctx = stream_context_create(['http' => ['method' => 'GET', 'header' => 'Accept: application/json']]);
    $res = @file_get_contents($url, false, $ctx);
    return $res ? json_decode($res, true) : null;
}

function api_post($path, $data) {
    $url = API_BASE . $path;
    $opts = [
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json\r\nAccept: application/json",
            'content' => json_encode($data)
        ]
    ];
    $ctx = stream_context_create($opts);
    $res = @file_get_contents($url, false, $ctx);
    return $res ? json_decode($res, true) : null;
}

function api_delete($path) {
    $url = API_BASE . $path;
    $opts = ['http' => ['method' => 'DELETE', 'header' => 'Accept: application/json']];
    $ctx = stream_context_create($opts);
    $res = @file_get_contents($url, false, $ctx);
    return $res ? json_decode($res, true) : null;
}
?>
