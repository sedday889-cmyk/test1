<?php

require_once __DIR__ . '/config.php';

/**
 * Sanitize user input
 */
function sanitizeInput($input) {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    return $input;
}

/**
 * Validate phone number
 */
function validatePhone($phone) {
    // убираем все кроме цифр и +
    $cleanPhone = preg_replace('/[^\d+]/', '', $phone);

    // если номер начинается с 8 и это 11 цифр → считаем, что это Россия
    if (preg_match('/^8\d{10}$/', $cleanPhone)) {
        $cleanPhone = '+7' . substr($cleanPhone, 1);
    }

    // если номер начинается с 7 и это 11 цифр → добавляем +
    if (preg_match('/^7\d{10}$/', $cleanPhone)) {
        $cleanPhone = '+' . $cleanPhone;
    }

    // проверка на международный формат E.164 (+ и 10–15 цифр)
    if (preg_match('/^\+\d{10,15}$/', $cleanPhone)) {
        return [
            'valid'   => true,
            'phone'   => $cleanPhone,
            'message' => 'Valid phone number'
        ];
    }

    return [
        'valid'   => false,
        'phone'   => $cleanPhone,
        'message' => 'Invalid phone number format. Use +XXXXXXXXXXX'
    ];
}


/**
 * Validate password
 */
function validatePassword($password) {
    $errors = [];

    // Check minimum length
    if (strlen($password) < MIN_PASSWORD_LENGTH) {
        $errors[] = 'Password must be at least ' . MIN_PASSWORD_LENGTH . ' characters long';
    }

    // Check for at least one number or letter
    if (!preg_match('/[a-zA-Z0-9]/', $password)) {
        $errors[] = 'Password must contain at least one letter or number';
    }

    // Check for common weak passwords
    $weakPasswords = ['123456', 'password', '123123', 'qwerty', 'abc123'];
    if (in_array(strtolower($password), $weakPasswords)) {
        $errors[] = 'Password is too common. Please choose a stronger password';
    }

    return [
        'valid' => empty($errors),
        'errors' => $errors,
        'message' => empty($errors) ? 'Valid password' : implode(', ', $errors)
    ];
}

/**
 * Validate name
 */
function validateName($name) {
    $name = sanitizeInput($name);

    if (empty($name)) {
        return [
            'valid' => false,
            'name' => $name,
            'message' => 'Name is required'
        ];
    }

    if (strlen($name) < 2) {
        return [
            'valid' => false,
            'name' => $name,
            'message' => 'Name must be at least 2 characters long'
        ];
    }

    if (strlen($name) > 100) {
        return [
            'valid' => false,
            'name' => $name,
            'message' => 'Name must be less than 100 characters'
        ];
    }

    // Check for valid characters (letters, spaces, some special chars)
    if (!preg_match('/^[a-zA-ZÀ-ÿА-я\s\-\'\.]+$/u', $name)) {
        return [
            'valid' => false,
            'name' => $name,
            'message' => 'Name contains invalid characters'
        ];
    }

    return [
        'valid' => true,
        'name' => $name,
        'message' => 'Valid name'
    ];
}

/**
 * Validate nickname
 */
function validateNickname($nickname) {
    $nickname = sanitizeInput($nickname);

    if (empty($nickname)) {
        return [
            'valid' => false,
            'nickname' => $nickname,
            'message' => 'Nickname is required'
        ];
    }

    if (strlen($nickname) < 3) {
        return [
            'valid' => false,
            'nickname' => $nickname,
            'message' => 'Nickname must be at least 3 characters long'
        ];
    }

    if (strlen($nickname) > 50) {
        return [
            'valid' => false,
            'nickname' => $nickname,
            'message' => 'Nickname must be less than 50 characters'
        ];
    }

    // Check for valid characters (letters and numbers only)
    if (!preg_match('/^[a-zA-Z0-9]+$/', $nickname)) {
        return [
            'valid' => false,
            'nickname' => $nickname,
            'message' => 'Nickname can only contain letters and numbers'
        ];
    }

    return [
        'valid' => true,
        'nickname' => $nickname,
        'message' => 'Valid nickname'
    ];
}

/**
 * Validate amount (payment amount)
 */
function validateAmount($amount) {
    // Convert to float
    $amount = floatval($amount);

    if ($amount <= 0) {
        return [
            'valid' => false,
            'amount' => $amount,
            'message' => 'Amount must be greater than 0'
        ];
    }

    if ($amount < 1) {
        return [
            'valid' => false,
            'amount' => $amount,
            'message' => 'Minimum amount is 1 manat'
        ];
    }

    if ($amount > 10000) {
        return [
            'valid' => false,
            'amount' => $amount,
            'message' => 'Maximum amount is 10,000 manat'
        ];
    }

    return [
        'valid' => true,
        'amount' => $amount,
        'message' => 'Valid amount'
    ];
}

/**
 * Validate email (optional for future use)
 */
function validateEmail($email) {
    $email = sanitizeInput($email);

    if (empty($email)) {
        return [
            'valid' => false,
            'email' => $email,
            'message' => 'Email is required'
        ];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return [
            'valid' => false,
            'email' => $email,
            'message' => 'Invalid email format'
        ];
    }

    return [
        'valid' => true,
        'email' => $email,
        'message' => 'Valid email'
    ];
}

/**
 * Validate form data (multiple fields at once)
 */
function validateRegistrationForm($data) {
    $errors = [];
    $validatedData = [];

    // Validate name
    $nameValidation = validateName($data['name'] ?? '');
    if (!$nameValidation['valid']) {
        $errors['name'] = $nameValidation['message'];
    } else {
        $validatedData['name'] = $nameValidation['name'];
    }

    // Validate phone
    $phoneValidation = validatePhone($data['phone'] ?? '');
    if (!$phoneValidation['valid']) {
        $errors['phone'] = $phoneValidation['message'];
    } else {
        $validatedData['phone'] = $phoneValidation['phone'];
    }

    // Validate password
    $passwordValidation = validatePassword($data['password'] ?? '');
    if (!$passwordValidation['valid']) {
        $errors['password'] = $passwordValidation['message'];
    } else {
        $validatedData['password'] = $data['password'];
    }

    // Validate referral (optional)
    if (!empty($data['referral'])) {
        $referralValidation = validateNickname($data['referral']);
        if (!$referralValidation['valid']) {
            $errors['referral'] = $referralValidation['message'];
        } else {
            $validatedData['referral'] = $referralValidation['nickname'];
        }
    }

    return [
        'valid' => empty($errors),
        'errors' => $errors,
        'data' => $validatedData
    ];
}

/**
 * Validate login form
 */
function validateLoginForm($data) {
    $errors = [];
    $validatedData = [];

    // Validate phone
    $phoneValidation = validatePhone($data['phone'] ?? '');
    if (!$phoneValidation['valid']) {
        $errors['phone'] = $phoneValidation['message'];
    } else {
        $validatedData['phone'] = $phoneValidation['phone'];
    }

    // Check password exists
    if (empty($data['password'])) {
        $errors['password'] = 'Password is required';
    } else {
        $validatedData['password'] = $data['password'];
    }

    return [
        'valid' => empty($errors),
        'errors' => $errors,
        'data' => $validatedData
    ];
}

/**
 * Check if request is POST
 */
function isPostRequest() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Check if request has required fields
 */
function hasRequiredFields($data, $requiredFields) {
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || empty(trim($data[$field]))) {
            return false;
        }
    }
    return true;
}

?>