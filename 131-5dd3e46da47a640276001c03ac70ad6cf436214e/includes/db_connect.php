<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';

$conn = mysqli_connect(DB_SERVERNAME, DB_USERNAME, DB_PASSWORD, DB_NAME);

if (!$conn) {
    echo "Connection failed!";
}

mysqli_set_charset($conn, "utf8mb4");

function checkAdmin() {
    $admin = $_GET[BASHLYK_USER];
    if ($admin != BASHLYK_PASS) {
        header("HTTP/1.0 404 Not Found");
        include($_SERVER['DOCUMENT_ROOT'] . '/pages/404.php');
        exit();
    }
}

function checkAdminPOST() {
    $admin = $_POST[BASHLYK_USER];
    if ($admin != BASHLYK_PASS) {
        header("HTTP/1.0 404 Not Found");
        include($_SERVER['DOCUMENT_ROOT'] . '/pages/404.php');
        exit();
    }
}


function validate($data) {
   $data = trim($data);
   $data = stripslashes($data);
   $data = htmlspecialchars($data);
   $data = addslashes($data);
   return $data;
}


function getLang() {
   // Получаем язык из cookie (по умолчанию 'ru')
   $language = $_COOKIE['language'] ?? 'tk';

   // Безопасная обработка - разрешаем только определенные языки
   $allowedLanguages = ['ru', 'en', 'tk']; // поддерживаемые языки
   if (!in_array($language, $allowedLanguages)) {
       $language = 'tk'; // язык по умолчанию
   }

   return $language;
}

function getCurrency() {
   $currency = $_COOKIE['currency'] ?? 'RUB';
   return $currency;
}

class PaymentSystem {
    private $conn;

    // Подключение к базе данных
    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Добавление новой транзакции
    public function addTransaction($user_phone, $turkmen_phone, $summ_manat, $service, $inv_id, $out_summ, $agreementAccepted, $balance_used = 0, $currency = null, $email = null) {
        $status = 'pending';

        $stmt = $this->conn->prepare("INSERT INTO transactions
            (user_phone, turkmen_phone, summ_manat, service, currency, email, inv_id, out_summ, status, agreement_accepted, balance_used)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("ssddssidsii",
            $user_phone, $turkmen_phone, $summ_manat, $service, $currency, $email, $inv_id, $out_summ, $status, $agreementAccepted, $balance_used);

        if ($stmt->execute()) {
            return true;
        } else {
            echo $stmt->error;
            return false;
        }
    }

    // Получение транзакции
    public function getTransaction($inv_id) {
        $stmt = $this->conn->prepare("SELECT * FROM transactions WHERE inv_id = ? LIMIT 1");
        $stmt->bind_param("i", $inv_id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Получение все транзакции
    public function getTransactions() {
        $stmt = $this->conn->prepare("SELECT * FROM transactions ORDER BY id DESC LIMIT 500");
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getTransactionsInArray($array) {
        // Генерируем плейсхолдеры для SQL
        $placeholders = implode(',', array_fill(0, count($array), '?'));
        
        $stmt = $this->conn->prepare("SELECT * FROM transactions WHERE inv_id IN ($placeholders)");

        // Создаём строку типов (все int → "i")
        $types = str_repeat('i', count($array));
        $stmt->bind_param($types, ...$array);

        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function hasTransactionFromPhone($ownPhone, $turkmenPhone) {
        $stmt = $this->conn->prepare("SELECT * FROM transactions WHERE (user_phone = ? OR turkmen_phone = ?) AND status = 'completed'");
        $stmt->bind_param("ss", $ownPhone, $turkmenPhone);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        return count($rows) == 0 ? false : true;
    }

    // Получение все completed транзакции
    public function getCompletedTransactions() {
        $stmt = $this->conn->prepare("SELECT * FROM transactions WHERE status IN ('completed', 'completed_returned', 'completed_warning') ORDER BY id DESC LIMIT 500");
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Получение все completed транзакции
    public function getOrdersTmcell() {
        $serviceSystem = new ServiceSystem($this->conn);
        $tmcellServiceId = $serviceSystem->getServiceIdFromName("TMCELL");
        $stmt = $this->conn->prepare("SELECT * FROM transactions WHERE status IN ('completed', 'completed_warning') AND admin_check = '0' and service = $tmcellServiceId ORDER BY id LIMIT 50");
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getNotCompletedOrders() {
        $serviceSystem = new ServiceSystem($this->conn);
        $tmcellServiceId = $serviceSystem->getServiceIdFromName("TMCELL");
        $telecomServiceId = $serviceSystem->getServiceIdFromName("TURKMEN TELECOM");
        $wifiServiceId = $serviceSystem->getServiceIdFromNameTK("Wi-Fi");
        $stmt = $this->conn->prepare("SELECT * FROM transactions WHERE status IN ('completed', 'completed_warning') AND admin_check = '0' AND service IN ($tmcellServiceId, $telecomServiceId, $wifiServiceId) ORDER BY id LIMIT 50");
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Получение последную транзакции
    public function getLastTransactionId() {
        $stmt = $this->conn->prepare("SELECT * FROM transactions ORDER BY `id` DESC LIMIT 1");
        $stmt->execute();

        $result = $stmt->get_result();
        return (int) $result->fetch_assoc()['id'];
    }

    // Обновление транзакции
    public function updateTransaction($inv_id, $status) {
        $stmt = $this->conn->prepare("UPDATE transactions SET status = ? WHERE inv_id = ?");
        $stmt->bind_param("si", $status, $inv_id);
        return $stmt->execute();
    }

    // Обновление транзакции admin_check
    public function updateAdminCheck($inv_id, $status) {
        $stmt = $this->conn->prepare("UPDATE transactions SET admin_check = ? WHERE inv_id = ?");
        $stmt->bind_param("ii", $status, $inv_id);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    // Проверка существования транзакции
    public function hasTransaction($inv_id) {
        $stmt = $this->conn->prepare("SELECT id FROM transactions WHERE inv_id = ? LIMIT 1");
        $stmt->bind_param("i", $inv_id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }

    public function getEnumValuesFromStatus() {
        $result = $this->conn->query("SHOW COLUMNS FROM `transactions` WHERE Field = 'status'");

        if (!$result) {
            error_log("Ошибка MySQL: " . $this->conn->error);
            return ['empty']; // значения по умолчанию
        }

        $row = $result->fetch_assoc();

        // Извлекаем значения ENUM из строки вида "enum('pending','completed','failed')"
        preg_match("/^enum\(\'(.*)\'\)$/", $row['Type'], $matches);
        if (isset($matches[1])) {
            return explode("','", $matches[1]);
        }


        return ['empty']; // Возвращаем пустой массив, если не удалось получить значения
    }

    public function generateSignature($out_summ, $inv_id) {
      return md5(
         MRH_LOGIN . ':' .
         $out_summ . ':' .
         $inv_id . ':' .
         MRH_PASS1
      );
    }

    public function generateSignature2($out_summ, $inv_id) {
      return md5(
         $out_summ . ':' .
         $inv_id . ':' .
         MRH_PASS2
      );
    }

    public function checkSignature($request){
      //$_REQUEST
      $out_summ = $request["OutSum"];
      $inv_id = $request["InvId"];
      $crc = strtoupper($request["SignatureValue"]);

      // build own CRC
      $my_crc = strtoupper($this->generateSignature2($out_summ, $inv_id));

      if ($my_crc != $crc) {
        //bad sign
        echo $my_crc . ' /=/ ' . $crc;
        return false;
      }

      return true;
    }

    public function getTransactionsInMonthForGraph() {
        $sql = "
            SELECT
                DATE(payment_date) AS day,
                COALESCE(SUM(summ_manat), 0) AS daily_sum
            FROM transactions
            WHERE payment_date >= DATE_SUB(CURRENT_DATE(), INTERVAL 30 DAY)
            AND status = 'completed'
            GROUP BY DATE(payment_date)
            ORDER BY day ASC
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $results = $result->fetch_all(MYSQLI_ASSOC);

        // Формируем данные для графика
        $dataPoints = [];
        $xValue = 10;

        foreach ($results as $row) {
            $dataPoints[] = [
                "x" => $xValue,
                "y" => (float)$row['daily_sum'],
                "label" => date("d M", strtotime($row['day'])) // Формат: "25 May"
            ];
            $xValue += 10;
        }

        return $dataPoints;
    }

    public function getCurrencyFromISOCode($isoCode) {
        $stmt = $this->conn->prepare("SELECT * FROM currencies WHERE code_iso = ? LIMIT 1");
        $stmt->bind_param("s", $isoCode);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }


    public function getCurrencies() {
        $stmt = $this->conn->prepare("SELECT * FROM currencies WHERE is_enabled = 1");
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getPaymentMethods() {
        $stmt = $this->conn->prepare("SELECT * FROM payment_methods WHERE is_enabled = 1");
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function isPaymentHasCurrency($paymentNameEn, $currency) {
        $curr = $this->getCurrencyFromISOCode($currency);
        $currId = $curr['id'];
        $paymentMethods = $this->getPaymentMethods();
        foreach ($paymentMethods as $method) {
            if ($paymentNameEn === $method['name_en'] && $currId == $method['currency_id']) {
                return true;
            }
        }

        return false;
    }

}

class SettingsSystem {
    private $conn;

    // Подключение к базе данных
    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getLanguages() {
        $stmt = $this->conn->prepare("SELECT * FROM languages");
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function hasLang($langCodeISO = 'tk') {
        $stmt = $this->conn->prepare("SELECT * FROM languages WHERE code_iso = ?");
        $stmt->bind_param("s", $langCodeISO);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }

    public function getLang($langCodeISO = 'tk') {
        $stmt = $this->conn->prepare("SELECT * FROM languages WHERE code_iso = ?");
        $stmt->bind_param("s", $langCodeISO);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result->num_rows > 0)
            return $langCodeISO;
        else return 'tk';
    }


}

class ServiceSystem {
    private $conn;

    // Подключение к базе данных
    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function addService($user_phone, $turkmen_phone) {
        $stmt = $this->conn->prepare("INSERT INTO transactions
            (user_phone, turkmen_phone, summ_manat, service, inv_id, out_summ, status)
            VALUES (?, ?, 0, 0, 0, 0, 'pending')");

        $stmt->bind_param("ss",
            $user_phone, $turkmen_phone);

        if ($stmt->execute()) {
            return true;
        } else {
            echo $stmt->error;
            return false;
        }
    }

    public function getService($id) {
        $stmt = $this->conn->prepare("SELECT * FROM services WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function isTMCELL($service=null) {
        return $service['name_en'] === 'TMCELL' ? true : false;
    }

    public function getServiceCommission($currency, $serviceId) {
        $paymentSystem = new PaymentSystem($this->conn);
        $currencyId = $paymentSystem->getCurrencyFromISOCode($currency)['id'];

        if ($currencyId == null) {
            return 20;
        }

        $stmt = $this->conn->prepare("SELECT * FROM commissions WHERE service_id = ? AND currency_id = ? LIMIT 1");
        $stmt->bind_param("ii", $serviceId, $currencyId);
        $stmt->execute();
        $result = $stmt->get_result();
        $res = $result->fetch_assoc();

        //if error 20% commission    
        if (!$res) {
            return 20;
        }

        return $res['commission'];
    }

    public function getServiceIdFromName($name) {
        $stmt = $this->conn->prepare("SELECT * FROM services WHERE name_en = UPPER(?) LIMIT 1");
        $stmt->bind_param("s", $name);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc()['id'];
    }

    public function getServiceIdFromNameTK($name) {
        $stmt = $this->conn->prepare("SELECT * FROM services WHERE name_tk = UPPER(?) LIMIT 1");
        $stmt->bind_param("s", $name);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc()['id'];
    }

    public function getEnabledServices() {
        $stmt = $this->conn->prepare("SELECT * FROM services WHERE is_enabled=True");
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAreas() {
        $stmt = $this->conn->prepare("SELECT * FROM areas WHERE is_enabled = 1");
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getCities() {
        $stmt = $this->conn->prepare("SELECT * FROM cities WHERE is_enabled = 1");
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getExchangeRate($currency, $serviceId) {
        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://api.exchangerate-api.com/v4/latest/USD');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                throw new Exception(curl_error($ch));
            }

            curl_close($ch);

            $data = json_decode($response, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('Ошибка декодирования JSON');
            }

            $commission = $this->getServiceCommission($currency, $serviceId);


            $exchangeRate = $data['rates'][$currency] / EXCHANGE_RATE_TMT;

            /*if ($currency == 'USD')
                $exchangeRate += $exchangeRate * 0.099; //robokassa exchange usd to rub rate*/
            $exchangeRate += $exchangeRate * ($commission / 100) ;

            return $exchangeRate;
        } catch (Exception $error) {
            error_log('Ошибка при получении курса: ' . $error->getMessage());
            return 20;
        }
    }

    public function getExchangeRateWithoutCommission($currency, $serviceId) {
        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://api.exchangerate-api.com/v4/latest/USD');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                throw new Exception(curl_error($ch));
            }

            curl_close($ch);

            $data = json_decode($response, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception('Ошибка декодирования JSON');
            }


            $exchangeRate = $data['rates'][$currency] / EXCHANGE_RATE_TMT;

            return $exchangeRate;
        } catch (Exception $error) {
            error_log('Ошибка при получении курса: ' . $error->getMessage());
            return 20;
        }
    }
}

class SMSSystem {
    private $conn;

    // Подключение к базе данных
    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function addMessage($message, $time, $type) {
        $stmt = $this->conn->prepare("INSERT INTO sms (message, time, type) VALUES (?, ?, ?)");

        $stmt->bind_param("sss", $message, $time, $type);

        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function getAllMessages() {
        $stmt = $this->conn->prepare("SELECT * FROM sms ORDER BY ID DESC");
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}

class BOTPaymentSystem {
    private $conn;

    // Подключение к базе данных
    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getBalance() {
        $url = 'http://bahbit.org:9090/balance';
        $headers = [
            'Authorization: Bearer ' . BAHBIT_TOKEN,
            'Content-Type: application/json; charset=UTF-8',
            'Host: bahbit.org:9090',
            'Accept-Encoding: gzip',
            'User-Agent: okhttp/3.9.1',
            'Connection: keep-alive'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'http_code' => $httpCode,
            'response' => gzdecode($response)
        ];
    }

    public function addTransaction($localId, $invId, $summ, $response) {
        $stmt = $this->conn->prepare("INSERT INTO bot_transactions (local_id, inv_id, summ, response) VALUES (?, ?, ?, ?)");

        $stmt->bind_param("iiis", $localId, $invId, $summ, $response);

        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function updateTransaction($localId, $response) {
        $stmt = $this->conn->prepare("UPDATE bot_transactions SET response = ? WHERE local_id = ?");

        $stmt->bind_param("si", $response, $localId);

        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function getTransactions() {
        $stmt = $this->conn->prepare("SELECT * FROM bot_transactions ORDER BY ID DESC");
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getTransaction($id) {
        $stmt = $this->conn->prepare("SELECT * FROM bot_transactions WHERE id = ? LIMIT 1");
        $stmt->bind_param("i",  $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function checkWithdraw($id) {
        $transaction = $this->getTransaction($id);
        $response = $transaction['response'];
        $prevResponse = $this->getTransaction($id-1)['response'];

        $balance = $this->getBalanceFromResponse($response);
        $prevBalance = $this->getBalanceFromResponse($prevResponse);

        if ($balance === null || $prevBalance === null)
            return false;

        $correctBalance = $prevBalance - ($transaction['summ'] * 100);

        return $correctBalance === $balance;
    }

    public function getLastLocalId() {
        $stmt = $this->conn->prepare("SELECT * FROM bot_transactions ORDER BY ID DESC LIMIT 1");
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc()['local_id'];
    }

    private function sendPayment($amount, $phone, $local_id, $provider_id) {
        //$provider_id 1=TMCELL 5=Telecom
        $url = 'http://bahbit.org:9090/payment';
        $headers = [
            'Authorization: Bearer ' . BAHBIT_TOKEN,
            'Content-Type: application/json; charset=UTF-8',
            'Host: bahbit.org:9090',
            'Accept-Encoding: gzip',
            'User-Agent: okhttp/3.9.1',
            'Connection: keep-alive'
        ];

        $data = [
            "collections" => null,
            "payments" => [
                [
                    "amount" => $amount,
                    "error" => ["id" => null],
                    "id" => 0,
                    "local_id" => $local_id,
                    "provider_id" => $provider_id,
                    "state" => 0,
                    "account" => $phone
                ]
            ],
            "states" => null,
            "stats" => null
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'http_code' => $httpCode,
            'response' => gzdecode($response)
        ];
    }

    public function pay($phone, $amount, $invId, $providerId) {
        $paymentSystem = new PaymentSystem($this->conn);

        //$transaction = $paymentSystem->getTransaction($invId);

        // Проверяем минимальную сумму (1 TMT)
        if ($amount < 1) {
            //Error: Minimum amount is 1 TMT
            return false;
        }

        // Форматируем номер телефона (удаляем +993 или другие коды)
        $formatted_phone = preg_replace('/^\+993/', '', $phone);
        $formatted_phone = preg_replace('/^993/', '', $formatted_phone);

        // Проверяем номер телефона
        if (strlen($formatted_phone) != 8 || !ctype_digit($formatted_phone)) {
            return false; //Error: Invalid phone number format
        }

        // Разделяем сумму на части, если она больше 500
        $payments = [];
        if ($amount <= 500) {
            $payments[] = $amount;
        } else {
            $full_payments = floor($amount / 500);
            $remainder = $amount % 500;

            for ($i = 0; $i < $full_payments; $i++) {
                $payments[] = 500;
            }

            if ($remainder > 0) {
                $payments[] = $remainder;
            }
        }

        // Отправляем платежи
        $results = [];
        $payed = True;
        foreach ($payments as $payment_amount) {
            $localId = $this->getLastLocalId();
            $this->addTransaction($localId + 1, $invId, $payment_amount, 'waiting');

            $result = $this->sendPayment($payment_amount * 100, $formatted_phone, $localId + 1, $providerId);
            $results[] = [
                'amount' => $payment_amount,
                'response' => $result
            ];

            $this->updateTransaction($localId + 1, $result['response']);

            $payState = $this->getPaymentState($result['response']);

            if ($payState == null || ($payState != 1 && $payState != 2) ) {
                $payed = false;
            }
        }

        $paymentSystem->updateAdminCheck($invId, 1);

        return $payed;
    }

    private function getBalanceFromResponse($json) {
        if ($json === null || empty($json))
            return null;

        try {
            $data = json_decode($json, true, 512);
            $balance = $data['data']['extras']['balance'] ?? null;
            return $balance;
        } catch (Exception $e) {
            error_log('Error processing Json');
            return null;
        }
    }

    private function getPaymentState($bahbitResponse) {
        try {
            $data = json_decode($bahbitResponse, true, 512);

            return $data['data']['payments'][0]['state'] ?? null;
        } catch (Exception $e) {
            error_log('Error processing API response: ' . $e->getMessage());
            return null;
        }
    }


}

?>