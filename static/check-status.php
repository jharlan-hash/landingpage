<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$allowedHosts = [
    'torrent.jacksovern.xyz',
    'lan.jacksovern.xyz',
    'status.lan.jacksovern.xyz',
    'files.lan.jacksovern.xyz',
    'dokploy.lan.jacksovern.xyz',
    'books.lan.jacksovern.xyz',
    'beszel.lan.jacksovern.xyz',
    'convert.lan.jacksovern.xyz',
    'git.lan.jacksovern.xyz',
    'ha.lan.jacksovern.xyz',
    'learn.lan.jacksovern.xyz',
    'yt.lan.jacksovern.xyz',
    'wiki.lan.jacksovern.xyz',
    'sync.lan.jacksovern.xyz',
    'vault.lan.jacksovern.xyz',
];

$host = $_GET['host'] ?? '';
if (!is_string($host) || !in_array($host, $allowedHosts, true)) {
    http_response_code(400);
    echo json_encode(['status' => 0, 'error' => 'Unknown service']);
    exit;
}

$handle = curl_init('https://' . $host . '/');
$options = [
    CURLOPT_NOBODY => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 3,
    CURLOPT_TIMEOUT => 5,
    CURLOPT_FOLLOWLOCATION => false,
    CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
];

if (str_ends_with($host, '.lan.jacksovern.xyz')) {
    $proxy = getenv('TAILNET_SOCKS5_PROXY');
    if ($proxy === false || $proxy === '') {
        http_response_code(503);
        echo json_encode(['status' => 0, 'error' => 'Tailnet proxy is not configured']);
        exit;
    }
    $options[CURLOPT_PROXY] = $proxy;
}

curl_setopt_array($handle, $options);

$result = curl_exec($handle);
$statusCode = $result === false ? 0 : (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
curl_close($handle);

echo json_encode(['status' => $statusCode]);
