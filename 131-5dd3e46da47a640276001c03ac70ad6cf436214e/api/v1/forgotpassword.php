<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/includes/config.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/includes/user_functions.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/includes/plusofon_api.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/includes/validators.php');
require_once($_SERVER['DOCUMENT_ROOT'] . '/includes/apihelper.php');

$apiHelper = new ApiHelper($conn);
$userSystem = new UserSystem($conn);
$phone = $_POST['phone'] ?? '';
$step = $_POST['step'];
$phoneValidation = validatePhone($phone);

if ($step == 'reset') {
    $verifToken = $_POST['verification_token'] ?? '';
    $code = $_POST['code'] ?? '';

    if (empty($verifToken) || empty($code)) {
        $apiHelper->showError('Неверные параметры');
        exit;
    }

    try {

        $newPassword = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $passwordValidation = validatePassword($newPassword);
        
        if (!$passwordValidation['valid']) {
            $apiHelper->showError($passwordValidation['message']);
            exit;
        } 

        if ($newPassword !== $confirmPassword) {
            $apiHelper->showError('error.passwords.not.match');
            exit;
        }


        // Verify code through Plusofon API
        $plusofon = new PlusofonAPI($conn);
        $result = $plusofon->verifyCode($verifToken, $code);

        if (!$result['success']) {
            $apiHelper->showError($result['error']);
            exit;
        }

        $user = $userSystem->getUserFromVerifToken($verifToken);
        if (!$user) {
            $apiHelper->showError('user_not_found');
            exit;
        }

        $stmt = $conn->prepare("UPDATE users SET verification_token = NULL, verification_expires_at = NULL WHERE id = ?");
        $stmt->bind_param("i", $user['id']);

        if (!$stmt->execute()) {
            $apiHelper->showError('database_error');
            exit;
        } 

        // Update password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashedPassword, $user['id']);

        if (!$stmt->execute()) {
            $apiHelper->showError('database_error_password');
            exit;
        }

        $result = array();
        $result['message'] = 'password changed';
        $apiHelper->showSuccess($result);
        exit;        

    } catch (Exception $e) {
        error_log("Verification error: " . $e->getMessage());
        $apiHelper->showError('verification_failed');
        exit;
    }
}

if (!$phoneValidation['valid']) {
    $apiHelper->showError($phoneValidation['message']);
    exit;
}

// Check if user exists
$user = $userSystem->getUserFromPhone($phoneValidation['phone']);
if (!$user) {
    $apiHelper->showError('user_not_found');
    exit;
}

try {
    $plusofon = new PlusofonAPI($conn);
    $pin = $plusofon->generatePin();
    $flashResult = $plusofon->sendFlashCall($phoneValidation['phone'], $pin);

    if ($flashResult['success'] && $flashResult['data']['success']) {
        $userSystem->changeVerifToken($user['id'], $flashResult['data']['data']['key']);
        $result = array();
        $result['verification_token'] = $flashResult['data']['data']['key'];
        $apiHelper->showSuccess($result);
        exit;
    } else {
        $apiHelper->showError('can_not_send');
        exit;
    }

} catch (Exception $e) {
    error_log("Resend error: " . $e->getMessage());
    $apiHelper->showError('error');
    exit;
}
?>