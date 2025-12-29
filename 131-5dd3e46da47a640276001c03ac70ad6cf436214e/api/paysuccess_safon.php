<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/user_functions.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/mailhelper.php';

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

$invId = $data['orderId'] ?? -1;

if (!is_array($data) || $data['status'] !== 'paid') {
    die('BAD STATUS');
}

$paymentSystem = new PaymentSystem($conn);
$serviceSystem = new ServiceSystem($conn);
$userSystem = new UserSystem($conn);
$mailHelper = new MailHelper($conn);

function showError($message) {
    global $mailHelper;
    global $invId;
    $mailHelper->sendMailToAdmin($message . $invId);
    die('YES' . $message . $invId);
}


function checkSignature() {
    global $raw;

    $clientId = SAFON_CLIENT_ID;
    $clientSecret = SAFON_CLIENT_SECRET;

    $headers = getallheaders();
    $signServer = $headers['X-Signature'] ?? '';
    $signMy = hash_hmac("sha256", $raw, $clientSecret);

    if (!hash_equals($signMy, $signServer)) {
        showError('wrong sign');
    }
}


checkSignature();

$transaction = $paymentSystem->getTransaction($invId);
$userEmail = $transaction['email'];

//WARNING!!! ORDER NOT FOUND
if ($transaction['status'] === null) {
    showError('ORDER NOT FOUND!');
}


//WARNING!!! AFTER THIS YOU CAN IF NOT PAIED 
if ($transaction['status'] !== 'pending') {
    //showError('BEFORE_OK!');
    die('YES' . 'BEFORE_OK!' . $invId);
}

//referral bonus
if ($userSystem->getUserPayment($invId)) {
    $payment = $userSystem->getUserPayment($invId);
    $userId = $payment['user_id'];
    $user = $userSystem->getUser($userId);
    $refBy = $user['ref_by'];

    if ($userSystem->isUserFirstPayment($userId) && $refBy != null) {
        $userSystem->processReferral($refBy, $userId, $invId);
    }
}


//set to completed
$result = $paymentSystem->updateTransaction($invId, 'completed');
$userSystem->updateUserPaymentStatus($invId, 'processing');
$mailHelper->sendPaymentStatusEmail($userEmail, "pending", $transaction['summ_manat'], $invId, "https://pully.ru/pages/orderstatus.php?id=" . $invId);

//if payed from balance
if ($transaction['balance_used'] == 1) {
    $payment = $userSystem->getUserPayment($invId);
    $userId = $payment['user_id'];
    $balance = $userSystem->getUserBalance($userId);
    $summ_manat = $transaction['summ_manat'];

    if ($balance > 0) {
        $subtractSumm = $balance;
        if ($summ_manat < $balance) {
            $subtractSumm = $summ_manat;
        }
        //use balans
        $userSystem->updateUserBalance($userId, $subtractSumm, 'subtract', $invId);
    } else {
        //he are trying to hack bonus system
        $userSystem->updateUserPaymentStatus($invId, 'failed');
        $paymentSystem->updateTransaction($invId, 'completed_warning');
        showError('he are trying to hack bonus system');
    }

}

//to bahbit
$serviceName = $serviceSystem->getService($transaction['service'])['name_en'];
if ($serviceName == 'TMCELL' || $serviceName == 'Turkmen Telecom') {
    $phone = $transaction['turkmen_phone'];
    $providerId = $serviceName === 'TMCELL' ? 1 : 5;
    $amount = $transaction['summ_manat'];
    $botPaymentSystem = new BOTPaymentSystem($conn);
    $payed = $botPaymentSystem->pay($phone, $amount, $invId, $providerId);

    if ($userSystem->getUserPayment($invId) && $payed)
        $userSystem->updateUserPaymentStatus($invId, 'paid');
    
    if (!$payed) 
        $paymentSystem->updateTransaction($invId, 'completed_warning');

    if ($payed)
        $mailHelper->sendPaymentStatusEmail($userEmail, "success", $transaction['summ_manat'], $invId, "https://pully.ru/pages/orderstatus.php?id=" . $invId);
}

if ($result) {
    echo "YES GOOD";
} else {
    showError('UPDATE_ERROR');
}

?>