<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/apihelper.php';


$id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
$paymentSystem = new PaymentSystem($conn);
$serviceSystem = new ServiceSystem($conn);
$apiHelper = new ApiHelper($conn);
$settingsSystem = new SettingsSystem($conn);
$serviceDB = $serviceSystem->getService($id);
$langCode = $settingsSystem->getLang($_GET['lang']);


if (!$serviceDB) {
    $apiHelper->showError('Неверные параметры');
    die();
}


$service = array();
$service['id'] = $serviceDB['id'];
$service['name'] = $serviceDB['name_' . $langCode];
$service['logo'] = "https://" . $_SERVER['SERVER_NAME'] . '/lib/thumb.php?src=' . '../images/' . $serviceDB['logo'] . '&zoom=1&size=';
$service['description'] = $serviceDB['description_' . $langCode];
$service['is_new'] = $serviceDB['is_new'];
if ($serviceSystem->isTMCELL($serviceDB)) {
    $service['regex'] = '^+993(6[1-5]|71)d{6}$';
} else {
    $areas = $serviceSystem->getAreas();
    foreach ($areas as $area) {
        $buff = array();
        $buff['id'] = $area['id'];
        $buff['name'] = $area['name_' . $langCode];
        $service['areas'][] = $buff;
    }
    $cities = $serviceSystem->getcities();
    foreach ($cities as $city) {
        $buff = array();
        $buff['id'] = $city['id'];
        $buff['name'] = $city['name_' . $langCode];
        $buff['code'] = $city['code'];
        $buff['regex'] = $city['regex'];
        $buff['area_id'] = $city['area_id'];
        $service['areas']['cities'][] = $buff;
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
    $service['payment_methods'][] = $buff;
}


$apiHelper->showSuccess($service);

?>