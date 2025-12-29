<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/user_functions.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/apihelper.php';


$userSystem = new UserSystem($conn);
$serviceSystem = new ServiceSystem($conn);
$paymentSystem = new PaymentSystem($conn);
$apiHelper = new ApiHelper($conn);
$settingsSystem = new SettingsSystem($conn);
$services = $serviceSystem->getEnabledServices();
$langCode = $settingsSystem->getLang($_GET['lang']);


$servicesFormatted = array();
foreach ($services as $value) {
    $service = array();
    $service['id'] = $value['id'];
    $service['name'] = $value['name_' . $langCode];
    $service['logo'] = "https://" . $_SERVER['SERVER_NAME'] . '/lib/thumb.php?src=' . '../images/' . $value['logo'] . '&zoom=1&size=';
    $service['description'] = $value['description_' . $langCode];
    $service['is_new'] = $value['is_new'];
    $servicesFormatted['services'][] = $service;
}

//payment history
$user = $userSystem->getUserFromToken($apiHelper->getBearerToken());

if ($user) {
    foreach ($userSystem->getUserPayments($user['id'], 20) as $value) {
        $buff = array();
        $buff['recipient_phone'] = $value['recipient_phone'];
        $buff['amount'] = $value['amount'];
        $buff['status'] = $value['status'];
        $buff['invid'] = $value['payment_id'];
        $buff['created_at'] = $value['created_at'];
        $servicesFormatted['payment_history'][] = $buff;
    }
}

$paymentMethods = $paymentSystem->getPaymentMethods();
foreach ($paymentMethods as $method) {
    $buff = array();
    $buff['id'] = $method['id'];
    $buff['name'] = $method['name_' . $langCode];
    $buff['name_en'] = $method['name_en'];
    $method['image'] = "https://" . $_SERVER['SERVER_NAME'] . '/images/' . $method['image'];
    $buff['min'] = $method['min'];
    $buff['max'] = $method['max'];
    $buff['currency_id'] = $method['currency_id'];
    $buff['send_code'] = $method['send_code'];
    $servicesFormatted['payment_methods'][] = $buff;
}



$apiHelper->showSuccess($servicesFormatted);
?>