<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/user_functions.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/apihelper.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/payment_helper.php';

$paymentSystem = new PaymentSystem($conn);
$serviceSystem = new ServiceSystem($conn);
$userSystem = new UserSystem($conn);
$apiHelper = new ApiHelper($conn);

function payFreekassa($shopId, $invId, $email, $amount, $paymentMethod) {
    global $paymentSystem;
    $paymentMethods = $paymentSystem->getPaymentMethods();
    foreach ($paymentMethods as $method) {
        if ($paymentMethod === $method['name_en']) {
            $paymentMethod = $method['send_code'];
        }
    }

    function getIP() {
        $ip = $_SERVER['REMOTE_ADDR'];

        if(isset($_SERVER['HTTP_X_REAL_IP'])) 
            $ip = $_SERVER['HTTP_X_REAL_IP'];

        if ($ip === '127.0.0.1') {
            $ip = '141.8.192.138';
        }

        return $ip;
    }
    
    $data = [
        'shopId' => $shopId,
        'nonce' => $invId,
        'paymentId' => $invId,
        'i' => $paymentMethod,
        'email' => $email,
        'ip' => getIP(),
        'amount' => $amount,
        'currency' => 'RUB'
    ];
    ksort($data);
    $sign = hash_hmac('sha256', implode('|', $data), FREEKASSA_API);
    $data['signature'] = $sign;

    $request = json_encode($data);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.fk.life/v1/orders/create');
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_FAILONERROR, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $request);
    $result = trim(curl_exec($ch));
    curl_close($ch);

    $response = json_decode($result, true);

    switch ($response['type'] ?? null) {
        case 'success':
            return [
                'result' => true,
                'link' => $response['location']
            ];
        case 'error':
            return [
                'result' => false,
                'message' => $response['message']
            ];
        default:
            return [
                'result' => false,
                'message' => empty($response['error']) ? 'error_unknown' : $response['error']
            ];
    }

}

function payRobokassa($merchantLogin, $outSumm, $invId, $desc, $isTest) {    
    // формирование подписи
    $crc  = $paymentSystem->generateSignature($outSumm, $invId);

    $url = "https://auth.robokassa.ru/Merchant/Index.aspx?MerchantLogin=$merchantLogin&OutSum=$outSumm&InvId=$invId&Description=$desc&SignatureValue=$crc&IsTest=$isTest";

    return [
        'result' => true,
        'link' => $url
    ];
}


$out_summ = 0;
$summ_manat = $_POST['amount']; 
$phone_own = $_POST['phone_own'];
$currency = $_POST['currency'];
$phone_turkmen = $_POST['phone'];
$service = (int) $_POST['service'];
$agreementAccepted = isset($_POST['agreement']) && $_POST['agreement'] === 'on';
$invId = 0;
$useBalance = ($_POST['use_balance'] === 'yes') ? 1 : 0;
$userEmail = $_POST['user_email'];
$paymentMethod = $_POST['payment_method'];

$required_fields = ['amount', 'phone_own', 'phone', 'service', 'currency', 'agreement', 'user_email', 'payment_method'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field])) {
        $apiHelper->showError('Неверные параметры');
        die();
    }
}

if (!$agreementAccepted) {
    $apiHelper->showError("Ошибка: Вы должны принять условия оферты");
    die();
}

if (!filter_var($userEmail, FILTER_VALIDATE_EMAIL)) {
    $apiHelper->showError("Невалидный email!");
    die();
}

$serviceRes = $serviceSystem->getService($service);
if (!$serviceRes || $serviceRes['is_enabled'] !== 1) {
    $apiHelper->showError("Невалидный service");
    die();
}

if (!$paymentSystem->isPaymentHasCurrency($paymentMethod, $currency === 'RUB' ? 'RUB' : 'USD'))
    $currency = $currency === 'RUB' ? 'USD' : 'RUB';
$serviceExchangeRate = $serviceSystem->getExchangeRate($currency, $service);

//с начала надо создать уникальный ид, потом надо передать его 
$invId = (( (int) (microtime(true) * 1000)) . random_int(100, 999));

//zashishonno poschitaem summu
$rubAmount = $summ_manat * $serviceExchangeRate;

//if payed from balance
$user = $userSystem->getUserFromToken($apiHelper->getBearerToken());
if ($useBalance == 1 && $user) {
    $balance = $userSystem->getUserBalance($user['id']);
    if ($balance > 0) {
        $subtractSumm = $balance;
        if ($summ_manat < $balance)
            $subtractSumm = $summ_manat;

        if ($subtractSumm == $summ_manat) {
            $rubAmount = MIN_RUB;
        } else $rubAmount -= $subtractSumm * $serviceExchangeRate;
    }
}

//wyplata
$out_summ = round($rubAmount, 2);

//inostrannaya walyute
/*if ($currency !== 'RUB') {
    $out_summ += $out_summ * 0.099;
}*/

//add to Database

$result = $paymentSystem->addTransaction($phone_own, $phone_turkmen, $summ_manat, $service, $invId, $out_summ, $agreementAccepted, $useBalance, $currency, $userEmail);

if (!$result) {
    $apiHelper->showError("ERROR PAYMENT");
    die();
}

// Record user payment history
if ($user) {
    $userSystem->recordUserPayment($user['id'], [
        'payment_id' => $invId,
        'recipient_phone' => $phone_turkmen,
        'amount' => $summ_manat,
        'currency' => $currency,
        'status' => 'pending'
    ]);
}


$serviceName = $serviceSystem->getService($service)['name_en'];
$desc = "Pully $serviceName";


$result = null;

if ($currency === 'RUB' && $paymentSystem->isPaymentHasCurrency($paymentMethod, $currency)) {
    $result = payFreekassa(FREEKASSA_ID, $invId, $userEmail, $out_summ, $paymentMethod);
} else {
    try {
        $safon = new SafonAPI();

        $data = array();
        $data['email'] = $userEmail;
        $data['service_name'] = $serviceName;
        $oneUSDWithoutPercent = ($serviceSystem->getExchangeRateWithoutCommission($currency, $service) * EXCHANGE_RATE_TMT);
        $inUSD = ($out_summ / $oneUSDWithoutPercent) / 1.15;
        $data['out_summ'] = $inUSD;
        $data['email'] = $userEmail;
        $data['invId'] = $invId;
        $sessionData = $safon->createSession($data);

        if (isset($sessionData["session_url"])) {
            $result = [
                'result' => true,
                'link' => $sessionData["session_url"]
            ];
        } else {
            $apiHelper->showError("Ответ API: <pre>" . print_r($sessionData, true) . "</pre>");
        }
    } catch (Exception $e) {
        $apiHelper->showError("Ошибка: " . $e->getMessage());
    }
}

if ($result['result'] === true) {
    $apiHelper->showSuccess([
        'link' => $result['link'],
        'invId' => $invId
    ]);
} else {
    $apiHelper->showError($result['message']);
}

?>