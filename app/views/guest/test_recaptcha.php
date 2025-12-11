<?php
$secret = '6LcdZvsrAAAAO3gw7OEnMK2nxkqWi0We6gwmnxv';
$response = $_POST['g-recaptcha-response'] ?? '';
$remoteip = $_SERVER['REMOTE_ADDR'];

if (empty($response)) {
    die('❌ No reCAPTCHA response detected. Try again.');
}

$url = 'https://www.google.com/recaptcha/api/siteverify';
$data = [
    'secret' => $secret,
    'response' => $response,
    'remoteip' => $remoteip
];

// Use cURL instead of file_get_contents
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
$result = curl_exec($ch);

if (curl_errno($ch)) {
    die('❌ cURL error: ' . curl_error($ch));
}
curl_close($ch);

if ($result === false) {
    echo "❌ Cannot connect to Google API. Please check server settings.";
} else {
    echo "✅ Connection OK<br><br>";
    echo "<pre>";
    print_r(json_decode($result, true));
    echo "</pre>";
}
