<?php
// test-postman.php - Direct test without Laravel
header('Content-Type: application/json');

// Load service account
$serviceAccountPath = __DIR__ . '/firebase/service-account.json';
$serviceAccount = json_decode(file_get_contents($serviceAccountPath), true);

// Get access token
function getAccessToken($serviceAccount) {
    $now = time();
    $header = json_encode(['alg' => 'RS256', 'typ' => 'JWT']);
    $payload = json_encode([
        'iss' => $serviceAccount['client_email'],
        'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
        'aud' => 'https://oauth2.googleapis.com/token',
        'exp' => $now + 3600,
        'iat' => $now
    ]);
    
    $base64UrlHeader = rtrim(strtr(base64_encode($header), '+/', '-_'), '=');
    $base64UrlPayload = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');
    
    $signingInput = $base64UrlHeader . '.' . $base64UrlPayload;
    
    $privateKey = str_replace("\\n", "\n", $serviceAccount['private_key']);
    $signature = '';
    openssl_sign($signingInput, $signature, $privateKey, 'SHA256');
    
    $base64UrlSignature = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
    $jwt = $signingInput . '.' . $base64UrlSignature;
    
    // Get token
    $ch = curl_init('https://oauth2.googleapis.com/token');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
    ]);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    return json_decode($response, true);
}

// Test
$tokenData = getAccessToken($serviceAccount);

echo json_encode([
    'service_account' => [
        'project_id' => $serviceAccount['project_id'],
        'client_email' => $serviceAccount['client_email'],
    ],
    'token_response' => $tokenData,
    'access_token_obtained' => isset($tokenData['access_token']),
    'access_token' => isset($tokenData['access_token']) ? 
        substr($tokenData['access_token'], 0, 50) . '...' : null,
], JSON_PRETTY_PRINT);