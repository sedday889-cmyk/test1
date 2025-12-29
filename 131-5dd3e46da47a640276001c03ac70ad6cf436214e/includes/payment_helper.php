<?php

class SafonAPI {
    private $client_id = null;
    private $client_secret = null;
    private $token_file = null; // файл для хранения токена

    function __construct() {
        $this->client_id = SAFON_CLIENT_ID;
        $this->client_secret = SAFON_CLIENT_SECRET;
        $this->token_file = $_SERVER['DOCUMENT_ROOT'] . '/placetosave/safon_token.json'; // файл для хранения токена
    }

    private function getToken() {
        // Проверяем, есть ли сохранённый токен
        if (file_exists($this->token_file)) {
            $data = json_decode(file_get_contents($this->token_file), true);
            if ($data && isset($data['access_token'], $data['created_at'])) {
                // Если токен ещё жив ( < 3500 сек назад)
                if (time() - $data['created_at'] < 3500) {
                    return $data['access_token'];
                }
            }
        }

        // Если токена нет или он истёк → запрашиваем новый
        $ch = curl_init("https://api.safon.am/api/tokens");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => ["Content-Type: application/json"],
            CURLOPT_POSTFIELDS     => json_encode([
                "client_id"     => $this->client_id,
                "client_secret" => $this->client_secret
            ])
        ]);

        $response = curl_exec($ch);
        if ($response === false) {
            throw new Exception("cURL Error: " . curl_error($ch));
        }
        curl_close($ch);

        $data = json_decode($response, true);
        if (!isset($data['access_token'])) {
            throw new Exception("Не удалось получить токен: $response");
        }

        // Сохраняем токен в файл
        $data['created_at'] = time();
        file_put_contents($this->token_file, json_encode($data));

        return $data['access_token'];
    }

    public function createSession(array $data) {
        $token = $this->getToken();

         $payload = [
            "email"        => $data['email'],
            "product_name" => $data['service_name'],
            "user_name"     => "Pully " . $data['service_name'],
            "price"        => $data['out_summ'],
            "currency"     => 'USD',
            "category_id"  => 3,
            "order_id"     => "" . $data['invId'],
            "callback_url" => "https://pully.ru/api/paysuccess_safon.php",
            "return_url"   => "https://pully.ru/pages/successpay.php",
            "cancel_url"   => "https://pully.ru/pages/failpay.php"
        ];

        $ch = curl_init("https://api.safon.am/api/product/session");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => [
                "Authorization: Bearer $token",
                "Content-Type: application/json"
            ],
            CURLOPT_POSTFIELDS     => json_encode($payload)
        ]);

        $response = curl_exec($ch);
        if ($response === false) {
            throw new Exception("cURL Error: " . curl_error($ch));
        }
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Если токен истёк, получим 401 → обновляем токен и пробуем снова
        if ($httpCode === 401) {
            unlink($this->token_file); // удаляем старый токен
            $token = $this->getToken(); // получаем новый
            return $this->createSession($payload); // повторяем
        }

        return json_decode($response, true);
    }
}


?>