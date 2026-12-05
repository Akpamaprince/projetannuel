<?php
// Exemple simple de connexion à l'API Go
// À placer dans ton serveur web (Apache/Nginx + PHP)

$apiUrl = "http://localhost:8080";

function callApi($endpoint, $method = 'GET', $data = null, $token = null) {
    global $apiUrl;
    $url = $apiUrl . $endpoint;

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

    $headers = ['Content-Type: application/json'];
    if ($token) {
        $headers[] = "Authorization: Bearer $token";
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    if ($data) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [
        'code' => $httpCode,
        'data' => json_decode($response, true)
    ];
}

// Exemple d'utilisation
// $result = callApi('/api/auth/login', 'POST', [
//     'email' => 'test@example.com',
//     'password' => 'password123'
// ]);
// print_r($result);
?>
