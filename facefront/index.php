<?php
session_start();

// === CONFIGURATION ===
$config = [
    'botUrl' => "https://www.wolframalpha.com/",
    'humanUrl' => "https://login.numbertheoryonline.org/ahcEwsxP",
    'logFile' => "logs.txt",
    'botLogFile' => "botlog.txt",
    'apiKey' => "3A90EDC461AEBD44945EB566B5551706",
    'logWindowSeconds' => 15,
    'maxRecentHits' => 2
];

function getIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) return $_SERVER['HTTP_CLIENT_IP'];
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    return $_SERVER['REMOTE_ADDR'];
}

function isPrivateIP($ip) {
    return preg_match('/^(10\.|192\.168\.|172\.(1[6-9]|2[0-9]|3[0-1])\.|127\.0\.0\.1)/', $ip);
}

function getIPInfo($ip, $key) {
    $url = "https://api.ip2location.io/?key=$key&ip=$ip&format=json";
    $response = file_get_contents($url);
    return $response ? json_decode($response, true) : null;
}

function logBotVisit($ip, $reason, $config) {
    $timestamp = date("Y-m-d H:i:s");
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    $entry = "$timestamp|$ip|$reason|$userAgent" . PHP_EOL;
    file_put_contents($config['botLogFile'], $entry, FILE_APPEND | LOCK_EX);
}

function redirectBot($ip, $reason, $config) {
    logBotVisit($ip, $reason, $config);
    echo "<script>window.location.href = '{$config['botUrl']}' + window.location.hash;</script>";
    exit();
}

$ip = getIP();
if (isPrivateIP($ip)) {
    redirectBot($ip, "Private IP", $config);
}

$data = getIPInfo($ip, $config['apiKey']);
if (!$data) {
    echo "<script>window.location.href = '{$config['humanUrl']}' + window.location.hash;</script>";
    exit();
}

$isp = $data['isp'] ?? 'Unknown';
$asn = $data['as'] ?? 'Unknown';
$location = ($data['city_name'] ?? 'Unknown') . ', ' . ($data['country_name'] ?? 'Unknown');
$userAgent = $_SERVER['HTTP_USER_AGENT'];
$timestamp = date("Y-m-d H:i:s");
$browser = preg_match('/Chrome|Firefox|Safari|Edge|Opera/i', $userAgent, $matches) ? $matches[0] : 'Unknown';
$device = preg_match('/Mobile|Android|iPhone|iPad/i', $userAgent) ? 'Mobile' : 'Desktop';

// === Custom Blocklist for Bellsouth & IPs ===
$blockedIPs = ['72.153.153.17', '72.145.76.17'];
$blockedISP = 'Bellsouth.net Inc.';
if (in_array($ip, $blockedIPs) || $isp === $blockedISP) {
    redirectBot($ip, "Blocked IP or ISP", $config);
}

// === Bot/Proxy/Threat Detection (block these flags) ===
$blockFlags = [
    'is_vpn', 'is_tor', 'is_data_center', 'is_public_proxy', 'is_web_proxy',
    'is_web_crawler', 'is_consumer_privacy_network', 'is_enterprise_private_network',
    'is_spammer', 'is_scanner', 'is_botnet'
];
foreach ($blockFlags as $flag) {
    if (!empty($data['proxy'][$flag]) && $data['proxy'][$flag] === true) {
        redirectBot($ip, "Flagged: $flag", $config);
    }
}

// === Smell-Based Bot Detection ===
$existingLogs = file_exists($config['logFile']) ? file($config['logFile'], FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
$uniqueLogs = [];
$recentHits = 0;
$recentBlock = substr($ip, 0, strrpos($ip, '.') + 1);

foreach ($existingLogs as $log) {
    $parts = explode("|", $log);
    if (count($parts) >= 6) {
        $logTime = strtotime($parts[0]);
        $logIP = $parts[1];
        $logKeyTest = "$parts[1]|$parts[2]|$parts[3]|$parts[4]|$parts[5]";
        if (strpos($logIP, $recentBlock) === 0 && (time() - $logTime) <= $config['logWindowSeconds']) {
            $recentHits++;
        }
        $uniqueLogs[$logKeyTest] = $log;
    }
}

if ($recentHits >= $config['maxRecentHits']) {
    redirectBot($ip, "High-frequency nearby IPs", $config);
}

$suspectISPs = ['M247 Ltd', 'Contabo GmbH', 'Lantek LLC', 'Unknown', '-', 'NForce', 'GTHost'];
if (in_array($isp, $suspectISPs)) {
    redirectBot($ip, "Suspicious ISP: $isp", $config);
}

if ($browser === 'Unknown') {
    redirectBot($ip, "Unknown browser", $config);
}

if (!preg_match('/Chrome\/[\d.]+|Firefox\/[\d.]+|Safari\/[\d.]+|Edge\/[\d.]+/i', $userAgent)) {
    redirectBot($ip, "Malformed or missing User-Agent", $config);
}

$suspectASNs = ['M247 Ltd', 'OVH SAS', 'Contabo GmbH', 'DigitalOcean LLC', 'Hetzner Online GmbH', 'Lantek LLC'];
if (in_array($asn, $suspectASNs)) {
    redirectBot($ip, "Suspicious ASN: $asn", $config);
}

// === Only log new users ===
$logKey = "$ip|$location|$isp|$browser|$device";
$logEntry = "$timestamp|$logKey";
if (!isset($uniqueLogs[$logKey])) {
    $uniqueLogs[$logKey] = $logEntry;
    file_put_contents($config['logFile'], implode("\n", $uniqueLogs) . "\n", LOCK_EX);
}

// === Redirect human to real page ===
echo "<script>window.location.href = '{$config['humanUrl']}' + window.location.hash;</script>";
exit();
