<?php
$ip = $_SERVER['REMOTE_ADDR'];
$response = file_get_contents("http://ipinfo.io/{$ip}/json");
$data = json_decode($response);

$country = $data->country ?? 'Unknown';

if (isset($_GET['currency'])) {
    $_SESSION['currency'] = $_GET['currency'];
}

// Detect location
$ip = $_SERVER['REMOTE_ADDR'];
$response = @file_get_contents("http://ipinfo.io/{$ip}/json");
$data = json_decode($response);
$country = $data->country ?? 'Unknown';

// Determine default currency
$defaultCurrency = ($country == 'NG') ? 'N' : (($country == 'US') ? '$' : '£');
$currency = $_SESSION['currency'] ?? $defaultCurrency;

echo "User country: " . $country; exit;
    ?>