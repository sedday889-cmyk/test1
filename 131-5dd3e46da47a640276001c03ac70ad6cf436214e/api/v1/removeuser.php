<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/apihelper.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/user_functions.php';


$apiHelper = new ApiHelper($conn);
$userSystem = new UserSystem($conn);


$nickname = $_GET['nickname'];

function removeUser($nickname) {
	global $conn;
	$stmt = $conn->prepare("SELECT id FROM users WHERE nickname = ? LIMIT 1");
    $stmt->bind_param("s", $nickname);
    $stmt->execute();
	if ($stmt->get_result()->num_rows <= 0) {
		return false;	
	}
	$stmt = $conn->prepare("DELETE FROM users WHERE nickname = ?");
	$stmt->bind_param("s", $nickname);
	return $stmt->execute();
}


if (empty($nickname)) {
	$apiHelper->showError('Field is empty');
	exit;
}


if (removeUser($nickname)) {
	$answer = array();
	$answer['message'] = 'Removed';
	$apiHelper->showSuccess($answer);
} else {
	$apiHelper->showError('User not found');
}



?>