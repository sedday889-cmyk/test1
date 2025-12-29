<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';

$admin = $_GET['admin'];
if ($admin != 33) {
    die("");
}

$smsSystem = new SMSSystem($conn);

$result = $smsSystem->addMessage($_POST['message'], $_POST['time'], $_POST['type']);


if ($result) {
    echo json_encode([
        'success' => 'true',
        'message' => 'ok'
    ]);
} else {
    echo json_encode([
        'success' => 'false',
        'message' => 'Query error'
    ]);
}

?>