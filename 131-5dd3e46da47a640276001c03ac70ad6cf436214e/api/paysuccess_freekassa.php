<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/user_functions.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/mailhelper.php';


// Получаем логин из запроса
$invId = isset($_REQUEST['MERCHANT_ORDER_ID']) ? trim($_REQUEST['MERCHANT_ORDER_ID']) : -1;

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


function getIP() {
    if(isset($_SERVER['HTTP_X_REAL_IP'])) return $_SERVER['HTTP_X_REAL_IP'];
    return $_SERVER['REMOTE_ADDR'];
}

function checkSignature() {
    $merchant_id = FREEKASSA_ID;
    $merchant_secret = FREEKASSA_KEY2;
    
    if (!in_array(getIP(), array('168.119.157.136', '168.119.60.227', '178.154.197.79', '51.250.54.238'))) {
        showError("PROBLEM!");//hacking attempt!
    }
    
    $sign = md5($merchant_id.':'.$_REQUEST['AMOUNT'].':'.$merchant_secret.':'.$_REQUEST['MERCHANT_ORDER_ID']);
    if ($sign != $_REQUEST['SIGN']) {
        showError('wrong sign');
    }
}


checkSignature();

$transaction = $paymentSystem->getTransaction($invId);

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
$mailHelper->sendPaymentStatusEmail($_REQUEST['P_EMAIL'], "pending", $transaction['summ_manat'], $invId, "https://pully.ru/pages/orderstatus.php?id=" . $invId);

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
        $mailHelper->sendPaymentStatusEmail($_REQUEST['P_EMAIL'], "success", $transaction['summ_manat'], $invId, "https://pully.ru/pages/orderstatus.php?id=" . $invId);
}

if ($result) {
    echo "YES GOOD";
} else {
    showError('UPDATE_ERROR');
}

?>