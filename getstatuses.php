<?php

require_once 'config.php';

$payload = [
    'date_from' => $dateFrom,
    'date_to' => $dateTo,
    'page' => 0,
    'limit' => 100
];

$ch = curl_init();

curl_setopt_array($ch, [
    CURLOPT_URL => CRM_URL . '/getstatuses',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'token: ' . CRM_TOKEN,
        'Content-Type: application/json'
    ],
    CURLOPT_POSTFIELDS => json_encode($payload)
]);

$response = curl_exec($ch);

curl_close($ch);

$result = json_decode($response, true);

$statuses = [];

if (!empty($result['data'])) {
    $statuses = is_array($result['data'])
        ? $result['data']
        : json_decode($result['data'], true);
}