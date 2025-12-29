<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';

class UserSystem {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    /**
     * Register a new user with optional referral - requires phone verification
     */
    public function registerUser($name, $phone, $password, $referral = null) {
        // Generate nickname from name
        $nickname = $this->generateNickname($name);

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Generate verification token
        $verificationToken = bin2hex(random_bytes(32));
        $verificationExpires = date('Y-m-d H:i:s', time() + 1800); // 30 minutes

        // Start transaction
        $this->conn->begin_transaction();

        //check referral
        if ($referral != null && !$this->nicknameExists($referral)) {
            return ['success' => false, 'error' => 'error.nickname_not_exists'];
        }

        try {

            // Send flash call verification
            require_once __DIR__ . '/plusofon_api.php';
            $plusofon = new PlusofonAPI($this->conn);
            $pin = $plusofon->generatePin();
            $flashResult = $plusofon->sendFlashCall($phone, $pin);

            if (!$flashResult['success']) {
                // Don't throw exception, just log and continue with local verification
                error_log('Flash call failed: ' . ($flashResult['message'] ?? 'Unknown error'));
            }

            if (!empty($flashResult['data']['data']['key'])) {
                $verificationToken = $flashResult['data']['data']['key'];
            }

            // Insert user with verification required
            $stmt = $this->conn->prepare("INSERT INTO users (name, phone, password, nickname, ref_by, phone_verified, verification_token, verification_expires_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $phoneVerified = 0; // FALSE for phone_verified
            $stmt->bind_param("sssssiss", $name, $phone, $hashedPassword, $nickname, $referral, $phoneVerified, $verificationToken, $verificationExpires);

            if (!$stmt->execute()) {
                // Check for duplicate phone number
                if ($this->conn->errno === 1062) {
                    throw new Exception('error.phone_exists');
                }
                throw new Exception("Failed to create user: " . $this->conn->error);
            }

            $userId = $this->conn->insert_id;

            // Store verification data in session for verification process
            require_once __DIR__ . '/session_manager.php';
            startSecureSession();

            $_SESSION['verify'] = [
                'user_id' => $userId,
                'phone' => $phone,
                'pin' => $pin,
                'expires_at' => time() + VERIFICATION_TIMEOUT,
                'last_sent' => time(),
                'referral' => $referral,
                'verification_token' => $verificationToken
            ];
            
            $this->conn->commit();
            return [
                'success' => true,
                'user_id' => $userId,
                'nickname' => $nickname,
                'requires_verification' => true,
                'verification_token' => $verificationToken
            ];

        } catch (Exception $e) {
            $this->conn->rollback();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Complete user registration after phone verification
     */
    public function completeRegistration($userId, $verificationToken) {
        // Verify token is valid and not expired
        $stmt = $this->conn->prepare("SELECT id, ref_by FROM users WHERE id = ? AND verification_token = ? AND verification_expires_at > NOW() LIMIT 1");
        $stmt->bind_param("is", $userId, $verificationToken);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return ['success' => false, 'error' => 'Invalid or expired verification token'];
        }

        $user = $result->fetch_assoc();
        $referral = $user['ref_by'];

        // Start transaction
        $this->conn->begin_transaction();

        try {
            // Mark phone as verified and clear verification token
            $stmt = $this->conn->prepare("UPDATE users SET phone_verified = TRUE, verification_token = NULL, verification_expires_at = NULL WHERE id = ?");
            $stmt->bind_param("i", $userId);
            $stmt->execute();

            $this->conn->commit();

            // Clear verification session data
            if (isset($_SESSION['verify'])) {
                unset($_SESSION['verify']);
            }

            return ['success' => true];

        } catch (Exception $e) {
            $this->conn->rollback();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Login user with phone and password
     */
    public function loginUser($phone, $password) {
        $stmt = $this->conn->prepare("SELECT id, name, password, token, nickname, phone, balance, phone_verified FROM users WHERE phone = ? LIMIT 1");
        $stmt->bind_param("s", $phone);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            return ['success' => false, 'error' => 'error.user_not_found'];
        }

        $user = $result->fetch_assoc();

        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'error' => 'error.invalid_password'];
        }

        // Check if phone is verified
        if (!$user['phone_verified']) {
            
            // Send flash call verification
            require_once __DIR__ . '/plusofon_api.php';
            $plusofon = new PlusofonAPI($this->conn);
            $pin = $plusofon->generatePin();
            $flashResult = $plusofon->sendFlashCall($phone, $pin);

            error_log(print_r($flashResult, true));

            if (!$flashResult['success'] || !$flashResult['data']['success']) {
                // Don't throw exception, just log and continue with local verification
                error_log('Flash call failed: ' . ($flashResult['data']['message'] ?? 'Unknown error'));
                return ['success' => false, 'error' => 'error.too_many_requests'];
            }

            // Store verification data in session for verification process
            require_once __DIR__ . '/session_manager.php';
            startSecureSession();

            // User exists but phone not verified - set up verification session
            $_SESSION['verify'] = [
                'user_id' => $user['id'],
                'phone' => $phone,
                'name' => 'User', // We don't have the name in login context
                'nickname' => '',
                'referral' => null,
                'verification_token' => $flashResult['data']['data']['key'],
                'expires_at' =>time() + VERIFICATION_TIMEOUT
            ];

            return [
                'success' => false,
                'error' => 'error.phone_not_verified',
                'requires_verification' => true,
                'user_id' => $user['id'],
                'phone' => $phone
            ];
        }

        // Phone is verified, proceed with login
        require_once __DIR__ . '/session_manager.php';
        startSecureSession();

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_nickname'] = $user['nickname'];
        $_SESSION['user_phone'] = $user['phone'];
        $_SESSION['user_balance'] = $user['balance'];
        $_SESSION['login_time'] = time();

        // Regenerate session ID for security
        session_regenerate_id(true);

        return ['success' => true, 'user' => $user];
    }

    /**
     * Logout user`
     */
    public function logoutUser() {
        require_once __DIR__ . '/session_manager.php';
        startSecureSession();

        // Clear all session data
        $_SESSION = array();

        // Destroy session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Destroy session
        session_destroy();

        return true;
    }

    /**
     * Generate unique nickname from name
     */
    public function generateNickname($name) {
        
        $transliteration = [
            'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd',
            'е' => 'e', 'ё' => 'yo', 'ж' => 'zh', 'з' => 'z', 'и' => 'i',
            'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n',
            'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't',
            'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'ts', 'ч' => 'ch',
            'ш' => 'sh', 'щ' => 'sch', 'ъ' => '', 'ы' => 'y', 'ь' => '',
            'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
            'А' => 'A', 'Б' => 'B', 'В' => 'V', 'Г' => 'G', 'Д' => 'D',
            'Е' => 'E', 'Ё' => 'Yo', 'Ж' => 'Zh', 'З' => 'Z', 'И' => 'I',
            'Й' => 'Y', 'К' => 'K', 'Л' => 'L', 'М' => 'M', 'Н' => 'N',
            'О' => 'O', 'П' => 'P', 'Р' => 'R', 'С' => 'S', 'Т' => 'T',
            'У' => 'U', 'Ф' => 'F', 'Х' => 'H', 'Ц' => 'Ts', 'Ч' => 'Ch',
            'Ш' => 'Sh', 'Щ' => 'Sch', 'Ъ' => '', 'Ы' => 'Y', 'Ь' => '',
            'Э' => 'E', 'Ю' => 'Yu', 'Я' => 'Ya'
        ];
        
        // Заменяем кириллические символы
        $transliterated = strtr($name, $transliteration);
        
        // Clean name and create base nickname
        $baseNickname = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($transliterated));
        $baseNickname = substr($baseNickname, 0, 20); // Limit length

        if (empty($baseNickname)) {
            $baseNickname = 'user'; // Запасной вариант, если после обработки ничего не осталось
        }

        // Check if nickname exists
        $nickname = $baseNickname;
        $counter = 1;

        while ($this->nicknameExists($nickname)) {
            $nickname = $baseNickname . $counter;
            $counter++;
        }

        return $nickname;
    }

    private function generateToken() {
        return bin2hex(random_bytes(32));
    }

    public function refreshUserToken($userId) {
        $stmt = $this->conn->prepare("UPDATE users SET token = ? WHERE id = ?");
        $newToken = $this->generateToken();
        $stmt->bind_param("si", $newToken, $userId);
        if ($stmt->execute()) {
            return $newToken;
        } else return false;
    }

    /**
     * Check if nickname exists
     */
    private function nicknameExists($nickname) {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE nickname = ? LIMIT 1");
        $stmt->bind_param("s", $nickname);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }

    /**
     * Process referral bonus
     */
    public function processReferral($referralNickname, $newUserId, $invId) {
        $refBonus = DEFAULT_REFERRAL_BONUS;
        $refBonusOwner = DEFAULT_REFERRAL_BONUS_OWNER;
        // Find referrer
        $stmt = $this->conn->prepare("SELECT id, balance FROM users WHERE nickname = ? LIMIT 1");
        $stmt->bind_param("s", $referralNickname);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            return false; // Invalid referral code
        }

        $referrer = $result->fetch_assoc();
        $referrerId = $referrer['id'];

        // Add bonus to both users
        // Update referrer balance
        $newReferrerBalance = $referrer['balance'] + $refBonusOwner;
        $stmt = $this->conn->prepare("UPDATE users SET balance = ? WHERE id = ?");
        $stmt->bind_param("di", $newReferrerBalance, $referrerId);
        $stmt->execute();

        // Update new user balance
        $stmt = $this->conn->prepare("UPDATE users SET balance = ? WHERE id = ?");
        $stmt->bind_param("di", $refBonus, $newUserId);
        $stmt->execute();

        // Update bonus received to true
        $stmt = $this->conn->prepare("UPDATE users SET bonus_received = 1 WHERE id = ?");
        $stmt->bind_param("i", $newUserId);
        $stmt->execute();

        //save history

        //ref owner
        $bonusType = 'ref_owner_earn';
        $stmt = $this->conn->prepare("INSERT INTO `bonus_history` (`user_id`, `inv_id`, `amount`, `type`) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $referrerId, $invId, $refBonusOwner, $bonusType);
        $stmt->execute();

        //ref client
        $bonusType = 'ref_client_earn';
        $stmt = $this->conn->prepare("INSERT INTO `bonus_history` (`user_id`, `inv_id`, `amount`, `type`) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $newUserId, $invId, $refBonus, $bonusType);
        $stmt->execute();

        return true;
    }

    /**
     * Get user by ID
     */
    public function getUser($userId) {
        $stmt = $this->conn->prepare("SELECT id, name, token, phone, nickname, balance, nickname_changed, created_at, ref_by FROM users WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // Ensure ref_by is always set to avoid undefined key errors
        if ($user && !isset($user['ref_by'])) {
            $user['ref_by'] = null;
        }

        return $user;
    }

    public function getUserFromToken($token) {
        $stmt = $this->conn->prepare("SELECT id, name, token, phone, nickname, balance, nickname_changed, created_at, ref_by FROM users WHERE token = ? LIMIT 1");
        $stmt->bind_param("s", $token);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // Ensure ref_by is always set to avoid undefined key errors
        if ($user && !isset($user['ref_by'])) {
            $user['ref_by'] = null;
        }

        return $user;
    }

    public function getUserFromVerifToken($verifToken) {
        $stmt = $this->conn->prepare("SELECT id, name, token, phone, nickname, balance, nickname_changed, created_at, ref_by FROM users WHERE verification_token = ? LIMIT 1");
        $stmt->bind_param("s", $verifToken);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        return $user;
    }

    public function getUserFromPhone($phone) {
        $stmt = $this->conn->prepare("SELECT id, name, token, phone, nickname, balance, nickname_changed, created_at, ref_by FROM users WHERE phone = ? LIMIT 1");
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        return $user;
    }

    public function changeVerifToken($userId, $newVerifToken) {
        if (!$this->getUser($userId)) {
            return ['success' => false, 'error' => 'error.user_not_found'];
        }

        $stmt = $this->conn->prepare("UPDATE users SET verification_token = ? WHERE id = ?");
        $stmt->bind_param("si", $newVerifToken, $userId);

        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => 'error.database'];
        }
    }

    /**
     * Update user nickname (one-time only)
     */
    public function updateNickname($userId, $newNickname) {
        // Check if user already changed nickname
        $user = $this->getUser($userId);
        if ($user['nickname_changed']) {
            return ['success' => false, 'error' => 'error.nickname_changed'];
        }

        // Check if new nickname is available
        if ($this->nicknameExists($newNickname)) {
            return ['success' => false, 'error' => 'error.nickname_exists'];
        }

        // Update nickname and mark as changed
        $stmt = $this->conn->prepare("UPDATE users SET nickname = ?, nickname_changed = TRUE WHERE id = ?");
        $stmt->bind_param("si", $newNickname, $userId);

        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => 'error.nickname_update_failed'];
        }
    }

    /**
     * Get user balance
     */
    public function getUserBalance($userId) {
        $stmt = $this->conn->prepare("SELECT balance FROM users WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['balance'];
        }

        return 0.00;
    }

    /**
     * Update user balance
     */
    public function updateUserBalance($userId, $amount, $operation = 'add', $invId = null) {
        $currentBalance = $this->getUserBalance($userId);

        if ($operation === 'subtract') {
            $newBalance = $currentBalance - $amount;
            if ($newBalance < 0) {
                return ['success' => false, 'error' => 'error.insufficient_balance'];
            }

            $bonusType = 'spend';
            //save history
            $stmt = $this->conn->prepare("INSERT INTO `bonus_history` (`user_id`, `inv_id`, `amount`, `type`) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiis", $userId, $invId, $amount, $bonusType);
            $stmt->execute();
        } else {
            $newBalance = $currentBalance + $amount;
        }

        $stmt = $this->conn->prepare("UPDATE users SET balance = ? WHERE id = ?");
        $stmt->bind_param("di", $newBalance, $userId);

        if ($stmt->execute()) {
            return ['success' => true, 'new_balance' => $newBalance];
        } else {
            return ['success' => false, 'error' => 'error.server_error'];
        }
    }

    /**
     * Record user payment
     */
    public function recordUserPayment($userId, $paymentData) {
        $stmt = $this->conn->prepare("INSERT INTO user_payments (user_id, payment_id, recipient_phone, amount, currency, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issdss",
            $userId,
            $paymentData['payment_id'],
            $paymentData['recipient_phone'],
            $paymentData['amount'],
            $paymentData['currency'],
            $paymentData['status']
        );

        return $stmt->execute();
    }

    public function updateUserPaymentStatus($invId, $status) {
        $stmt = $this->conn->prepare("UPDATE user_payments SET status = ? WHERE payment_id = ?");
        $stmt->bind_param("si", $status, $invId);
        return $stmt->execute();
    }

    public function normalizePaymentStatus($status) {
        switch (strtolower($status)) {
            case 'completed':
                return 'paid';
            case 'completed_warning':
                return 'processing';
            case 'failed':
                return 'failed';
            case 'pending':
                return 'pending';
            case 'completed_returned':
                return 'refunded';
            default:
                return 'processing';
        }
    }


    public function getUserPayment($invId) {
        $stmt = $this->conn->prepare("SELECT * FROM user_payments WHERE payment_id = ?");
        $stmt->bind_param("i", $invId);
        $stmt->execute();
        $result = $stmt->get_result();
        // Если запись найдена, возвращаем ассоциативный массив с данными
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return false;
    }

    /**
     * Get user payment history
     */
    public function getUserPayments($userId, $limit = 50, $page = 1) {
        if ($page < 1) $page = 1;
        $offset = ($page - 1) * $limit;
        
        $stmt = $this->conn->prepare("SELECT * FROM user_payments WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?");
        $stmt->bind_param("iii", $userId, $limit, $offset);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function isUserFirstPayment($userId) {
        //check before has payment
        $stmt = $this->conn->prepare("SELECT * FROM user_payments WHERE user_id = ? AND status = 'paid'");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);

        if (count($rows) != 0) {
            return false;
        }


        $user = $this->getUser($userId);
        $paymentHistory = $this->getUserPayments($userId);
        $paymentSystem = new PaymentSystem($this->conn);

        foreach ($paymentHistory as $index => $payment) {
            //check before has payment in other accounts
            $stmt = $this->conn->prepare("SELECT * FROM user_payments WHERE recipient_phone = ? AND status = 'paid'");
            $stmt->bind_param("s", $payment['recipient_phone']);
            $stmt->execute();
            $result = $stmt->get_result();
            $rows = $result->fetch_all(MYSQLI_ASSOC);

            if (count($rows) != 0) {
                return false;
            }

            //check before has payment in not logged users
            //$bool = $paymentSystem->hasTransactionFromPhone($user['phone'], $payment['recipient_phone']);
            //if ($bool)
                //return false;
        }

        return true;
    }

    /**
     * Get referral statistics
     */
    public function getReferralStats($userId) {
        $user = $this->getUser($userId);

        // Count referrals
        $stmt = $this->conn->prepare("SELECT COUNT(*) as referral_count FROM users WHERE ref_by = ? AND bonus_received = 1");
        $stmt->bind_param("s", $user['nickname']);
        $stmt->execute();
        $result = $stmt->get_result();
        $referralCount = $result->fetch_assoc()['referral_count'];

        // Calculate earnings from referrals
        $referralEarnings = $referralCount * DEFAULT_REFERRAL_BONUS;

        return [
            'referral_count' => $referralCount,
            'referral_earnings' => $referralEarnings,
            'referral_link' => BASE_URL . '/pages/ref.php?ref=' . $user['nickname'],
            'referred_by' => $user['ref_by']
        ];
    }
}

?>