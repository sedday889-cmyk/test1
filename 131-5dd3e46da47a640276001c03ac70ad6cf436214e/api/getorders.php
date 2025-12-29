<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';

// Проверка админских прав
checkAdmin();

// Инициализация систем
$paymentSystem = new PaymentSystem($conn);
$serviceSystem = new ServiceSystem($conn);

// Получение данных
$orders = $paymentSystem->getNotCompletedOrders();
$statuses = $paymentSystem->getEnumValuesFromStatus();

// Подготовка данных для вывода
$result = [
    'status' => 'success',
    'data' => [
        'orders' => [],
        'statuses' => $statuses
    ]
];

foreach ($orders as $order) {
    $result['data']['orders'][] = [
        'inv_id' => $order['inv_id'],
        'turkmen_phone' => $order['turkmen_phone'],
        'summ_manat' => $order['summ_manat']
    ];
}

// Вывод в JSON
header('Content-Type: application/json');
echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);



?>