<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/apihelper.php';

$apiHelper = new ApiHelper($conn);
$serviceSystem = new ServiceSystem($conn);


$currency = $_GET['currency'];
$serviceId = filter_var($_GET['service_id'], FILTER_VALIDATE_INT);

$required_fields = ['currency', 'service_id'];
foreach ($required_fields as $field) {
    if (!isset($_GET[$field])) {
        $apiHelper->showError('Неверные параметры');
        die();
    }
}


$serviceRate = $serviceSystem->getExchangeRate($currency, $serviceId);


if ($serviceRate != null) {
    $apiHelper->showSuccess([
        'rate' => $serviceRate
    ]);
} else {
    $apiHelper->showError('ERROR');
}


?>