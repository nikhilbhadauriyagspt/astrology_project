<?php
namespace App\Prokerala;

use App\Database;
use PDO;

/**
 * Prokerala API Client Wrapper (LIVE VERSION)
 */
class Client {
    private $clientId;
    private $clientSecret;
    private $db;

    public function __construct() {
        $this->clientId = PROKERALA_CLIENT_ID;
        $this->clientSecret = PROKERALA_CLIENT_SECRET;
        $this->db = Database::getInstance();
    }

    private function getAccessToken() {
        $stmt = $this->db->prepare("SELECT access_token, expires_at FROM api_tokens WHERE expires_at > ? LIMIT 1");
        $stmt->execute([time()]);
        $row = $stmt->fetch();

        if ($row) return $row['access_token'];

        return $this->requestNewToken();
    }

    private function requestNewToken() {
        $url = "https://api.prokerala.com/token";
        $postData = [
            'grant_type' => 'client_credentials',
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        $response = curl_exec($ch);
        $data = json_decode($response, true);
        curl_close($ch);

        if (isset($data['access_token'])) {
            $token = $data['access_token'];
            $expiresAt = time() + ($data['expires_in'] ?? 3600) - 60;
            
            // Clear all old tokens
            $this->db->query("DELETE FROM api_tokens");
            
            $stmt = $this->db->prepare("INSERT INTO api_tokens (access_token, expires_at) VALUES (?, ?)");
            $stmt->execute([$token, $expiresAt]);
            return $token;
        }

        throw new \Exception("Prokerala API Auth Failed. Please check your Live Client ID and Secret.");
    }

    public function fetch($endpoint, $params = []) {
        $token = $this->getAccessToken();
        
        // Clean endpoint from leading slash
        $endpoint = ltrim($endpoint, '/');
        
        // Add Language Parameter
        if (defined('USER_LANG') && USER_LANG) {
            $params['la'] = USER_LANG;
        }
        
        // Build URL - Base is always https://api.prokerala.com/v2/
        $url = "https://api.prokerala.com/v2/" . $endpoint . "?" . http_build_query($params);
        
        return $this->makeCurlCall($url, $token);
    }

    private function makeCurlCall($url, $token) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer $token", 
            "Accept: application/json, image/svg+xml"
        ]);
        $res = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        curl_close($ch);

        if ($httpCode !== 200) {
            $errData = json_decode($res, true);
            $errorMsg = $errData['errors'][0]['detail'] ?? 'API Error';
            
            // If language is invalid, retry with English
            if (strpos(strtolower($errorMsg), 'language') !== false && strpos($url, 'la=') !== false) {
                $newUrl = preg_replace('/la=[a-z]{2}/', 'la=en', $url);
                return $this->makeCurlCall($newUrl, $token);
            }

            return [
                'status' => 'error', 
                'message' => $errorMsg, 
                'code' => $httpCode
            ];
        }

        if (strpos($contentType, 'svg') !== false || strpos($res, '<svg') !== false) {
            return ['status' => 'success', 'format' => 'raw', 'data' => $res];
        }

        return ['status' => 'success', 'format' => 'json', 'data' => json_decode($res, true)];
    }
}
?>