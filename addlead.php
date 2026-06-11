<?php

require_once 'config.php';

$ip = $_SERVER['REMOTE_ADDR'];

$landingUrl =
    (isset($_SERVER['HTTPS']) ? 'https://' : 'http://')
    . $_SERVER['HTTP_HOST'];

$data = [
    'firstName' => $_POST['firstName'],
    'lastName' => $_POST['lastName'],
    'phone' => $_POST['phone'],
    'email' => $_POST['email'],

    'countryCode' => COUNTRY_CODE,
    'box_id' => BOX_ID,
    'offer_id' => OFFER_ID,
    'password' => PASSWORD,
    'language' => LANGUAGE,

    'ip' => $ip,
    'landingUrl' => $landingUrl
];

$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => CRM_URL . '/addlead',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'token: ' . CRM_TOKEN,
        'Content-Type: application/json'
    ],
    CURLOPT_POSTFIELDS => json_encode($data)
]);

$response = curl_exec($ch);

curl_close($ch);

$result = json_decode($response, true);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
</head>
<body>

<pre>
<?php print_r($result); ?>
</pre>

<a href="index.php">Back</a>

</body>
</html>