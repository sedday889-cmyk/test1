<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/apihelper.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/user_functions.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/validators.php';

$apiHelper = new ApiHelper($conn);
$userSystem = new UserSystem($conn);

$formData = [
    'name' => $_POST['name'] ?? '',
    'phone' => $_POST['phone'] ?? '',
    'password' => $_POST['password'] ?? '',
    'referral' => $_POST['referral'] ?? ''
];

$validation = validateRegistrationForm($formData);


$user = $userSystem->getUserFromPhone($validation['data']['phone']);
if ($user != null) {
    $apiHelper->showError('error.phone_exists');
    exit;
}

if ($validation['valid']) {
    $result = $userSystem->registerUser(
        $validation['data']['name'],
        $validation['data']['phone'],
        $validation['data']['password'],
        $validation['data']['referral'] ?? null
    );

    if ($result['success']) {
        $newToken = $userSystem->refreshUserToken($result['user_id']);
        $buff = array();
        $buff['token'] = $newToken;
        $buff['requires_verification'] = $result['requires_verification'];
        $buff['verification_token'] = $result['verification_token'];
        $apiHelper->showSuccess($buff);
        exit();
    } else {
        $apiHelper->showError($result['error']);
    }
} else {
    if ($validation['errors']['phone']) {
        $apiHelper->showError($validation['errors']['phone']);
    } elseif ($validation['errors']['password']) {
        $apiHelper->showError($validation['errors']['password']);
    } elseif ($validation['errors']['name']) {
        $apiHelper->showError($validation['errors']['name']);
    } elseif ($validation['errors']['referral']) {
        $apiHelper->showError($validation['errors']['referral']);
    } else $apiHelper->showError($validation['errors']);
}

?>