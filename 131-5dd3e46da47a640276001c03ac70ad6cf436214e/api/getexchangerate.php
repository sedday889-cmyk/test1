<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';

$currency = $_GET['currency'];
$serviceId = (int) $_GET['service_id'];


$required_fields = ['currency', 'service_id'];
foreach ($required_fields as $field) {
    if (!isset($_GET[$field])) {
        die("Ошибка: Не указано поле");
    }
}


$serviceSystem = new ServiceSystem($conn);
$serviceRate = $serviceSystem->getExchangeRate($currency, $serviceId);



if ($serviceRate != null) {
    echo json_encode([
        'success' => true,
        'rate' => $serviceRate
    ], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        'success' => false,
        'text' => 'ERROR'
    ], JSON_UNESCAPED_UNICODE);
}


?>