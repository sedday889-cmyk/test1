<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';

checkAdminPOST();


$transactionId = $_POST['transaction_id'];
$verify = $_POST['verify'];


$paymentSystem = new PaymentSystem($conn);
$result = $paymentSystem->updateAdminCheck($transactionId, $verify);


header('Content-Type: application/json');

// Успешный ответ
if ($result) {
    http_response_code(200);
    echo json_encode(['success' => true, 'data' => 'ok']);
}
// Ошибка
else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Неверные данные']);
}
exit;


?>