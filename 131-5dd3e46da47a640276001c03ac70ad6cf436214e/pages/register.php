<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start output buffering to catch any early errors
ob_start();

try {
    require_once __DIR__ . '/../includes/config.php';
    require_once __DIR__ . '/../includes/db_connect.php';
    require_once __DIR__ . '/../includes/user_functions.php';
    require_once __DIR__ . '/../includes/validators.php';
    require_once __DIR__ . '/../includes/session_manager.php';

    // Start secure session immediately after includes
    startSecureSession();

    // Redirect if already logged in
    if (isLoggedIn()) {
        header("Location: " . BASE_URL . "/pages/profile.php");
        exit();
    }

    $errors = [];
    $referral = isset($_GET['ref']) ? sanitizeInput($_GET['ref']) : '';

    // Handle form submission
    if (isPostRequest()) {
        // Debug: Log POST data
        error_log("Registration form submitted with data: " . json_encode($_POST));
        
        $formData = [
            'name' => $_POST['name'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'password' => $_POST['password'] ?? '',
            'referral' => $_POST['referral'] ?? ''
        ];

        // Debug: Log form data
        error_log("Processed form data: " . json_encode($formData));

        // Validate form data
        $validation = validateRegistrationForm($formData);
        
        // Debug: Log validation result
        error_log("Validation result: " . json_encode($validation));

        if ($validation['valid']) {
            // Register user
            $userSystem = new UserSystem($conn);
            $result = $userSystem->registerUser(
                $validation['data']['name'],
                $validation['data']['phone'],
                $validation['data']['password'],
                $validation['data']['referral'] ?? null
            );

            if ($result['success']) {
                if ($result['requires_verification']) {
                    // Registration successful - redirect to verification page
                    header("Location: " . BASE_URL . "/pages/verify.php");
                    exit();
                } else {
                    // Verification bypassed or not required - login immediately
                    $userSystem = new UserSystem($conn);
                    $loginResult = $userSystem->loginUser($validation['data']['phone'], $validation['data']['password']);

                    if ($loginResult['success']) {
                        // Redirect to profile page with success message
                        $message = isset($result['bypass_verification']) ? 'registered_dev' : 'registered';
                        header("Location: " . BASE_URL . "/pages/profile.php?$message=1");
                    } else {
                        // Redirect to login page if auto-login fails
                        header("Location: " . BASE_URL . "/pages/login.php?registered=1");
                    }
                    exit();
                }
            } else {
                $errors['general'] = $result['error'];
            }
        } else {
            $errors = $validation['errors'];
        }
    }

} catch (Exception $e) {
    // Log the error
    error_log("Registration error: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    
    // Set error message
    $errors['general'] = "System error occurred. Please try again later.";
    
    // In development, show the actual error
    if (defined('DEVELOPMENT_MODE') && DEVELOPMENT_MODE === true) {
        $errors['general'] = "Error: " . $e->getMessage();
    }
} catch (Error $e) {
    // Log PHP errors
    error_log("PHP Error in registration: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    
    $errors['general'] = "System error occurred. Please try again later.";
    
    // In development, show the actual error
    if (defined('DEVELOPMENT_MODE') && DEVELOPMENT_MODE === true) {
        $errors['general'] = "PHP Error: " . $e->getMessage();
    }
}

// Clear any output buffer
ob_end_clean();
?>

<!DOCTYPE html>
<html lang="tk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agza bolmak - <?= TITLE ?></title>
    <meta name="theme-color" content="#0066CC">
    <link rel="icon" href="<?= BASE_URL ?>/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="<?= BASE_URL ?>/favicon.ico" type="image/x-icon">
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/favicon.png">
    <link rel="apple-touch-icon" href="<?= BASE_URL ?>/images/apple-touch-icon.png">
    <link rel="stylesheet" href="<?= BASE_URL ?>/styles/main.css?v=<?=VERSION ?>">
    <style>
        .auth-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .auth-header h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: #0066CC;
        }

        .form-group.error input {
            border-color: #dc3545;
        }

        .error-message {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }

        .btn-primary {
            width: 100%;
            padding: 15px;
            background: #0066CC;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background: #0052a3;
        }

        .auth-links {
            text-align: center;
            margin-top: 20px;
        }

        .auth-links a {
            color: #0066CC;
            text-decoration: none;
        }

        .auth-links a:hover {
            text-decoration: underline;
        }

        .referral-info {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #b3d9ff;
            color: #0066CC;
        }

        .form-note {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .auth-container {
                margin: 20px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <?php include(__DIR__ . '/../includes/header.php') ?>

    <div class="auth-container">
        <div class="auth-header">
            <h1 data-key="register.title">Agza bolmak</h1>
            <p data-key="register.subtitle">Öz hasabyňyzy dörediň we artykmaçlyklary ulanyn</p>
        </div>

        <?php if (!empty($referral)): ?>
            <div class="referral-info">
                <strong data-key="register.referral_bonus">🎉 Bonus!</strong>
                <span data-key="register.referral_text">Siz <?= htmlspecialchars($referral) ?> tarapyndan çagyrylýarsyňyz. Agza bolanyňyzdan soň ikimize hem +<?= DEFAULT_REFERRAL_BONUS ?> manat bonus!</span>
            </div>
        <?php endif; ?>

        <?php if (isset($errors['general'])): ?>
            <div class="error-message" style="background: #f8d7da; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f5c6cb;"><p data-key="<?= htmlspecialchars($errors['general']) ?>"></p>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group <?= isset($errors['name']) ? 'error' : '' ?>">
                <label for="name" data-key="register.name_label">Doly adyňyz</label>
                <input type="text" id="name" name="name"
                       data-key="register.name_placeholder"
                       placeholder="Adyňyzy we familiýaňyzy giriziň"
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                <?php if (isset($errors['name'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['name']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group <?= isset($errors['phone']) ? 'error' : '' ?>">
                <label for="phone" data-key="register.phone_label">Telefon belgiňiz</label>
                <input type="tel" id="phone" name="phone"
                       data-key="register.phone_placeholder"
                       placeholder="+7 yada +993 bilen başlaýan belgi"
                       value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
                <div class="form-note" data-key="register.phone_note">
                    Mysal: +7xxxxxxxxxx yada +993xxxxxxxx
                </div>
                <?php if (isset($errors['phone'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['phone']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group <?= isset($errors['password']) ? 'error' : '' ?>">
                <label for="password" data-key="register.password_label">Parol</label>
                <input type="password" id="password" name="password"
                       data-key="register.password_placeholder"
                       placeholder="Azyndan <?= MIN_PASSWORD_LENGTH ?> harp" 
                       minlength="<?= MIN_PASSWORD_LENGTH ?>"
                       maxlength="128"
                       oninput="validatePasswordStrength(this)"
                       required>
                <div class="form-note" data-key="register.password_note">
                    Azyndan <?= MIN_PASSWORD_LENGTH ?> simwol, harp ýa-da san bolmaly
                </div>
                <?php if (isset($errors['password'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['password']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group <?= isset($errors['referral']) ? 'error' : '' ?>">
                <label for="referral" data-key="register.referral_label">Çagyryş kody (hökmany däl)</label>
                <input type="text" id="referral" name="referral"
                       data-key="register.referral_placeholder"
                       placeholder="Dostuňyzyň nickname"
                       value="<?= htmlspecialchars($_POST['referral'] ?? $referral) ?>">
                <div class="form-note" data-key="register.referral_note">
                    Dogrudan çagyryş kody beren bolsaňyz, ikimize hem +<?= DEFAULT_REFERRAL_BONUS ?> manat bonus!
                </div>
                <?php if (isset($errors['referral'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['referral']) ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-primary" data-key="register.submit_btn">
                Agza bolmak
            </button>
        </form>

        <div class="auth-links">
            <p data-key="register.have_account">Eýýäm hasabyňyz barmy?</p>
            <a href="<?= BASE_URL ?>/pages/login.php" data-key="register.login_link">Giriş ediň</a>
        </div>
    </div>

    <?php include(__DIR__ . '/../includes/footer.php') ?>

    <script>
        // Update dynamic content with translations and variable substitution
        function updateDynamicContent() {
            const lang = document.documentElement.lang || 'tk';

            // Update all elements with data-key attributes
            document.querySelectorAll('[data-key]').forEach(element => {
                const key = element.getAttribute('data-key');
                if (translations[lang] && translations[lang][key]) {
                    let text = translations[lang][key];

                    // Handle variable substitutions
                    const minLength = <?= MIN_PASSWORD_LENGTH ?>;
                    const bonusAmount = <?= DEFAULT_REFERRAL_BONUS ?>;

                    text = text.replace('{min}', minLength);
                    text = text.replace('{bonus}', bonusAmount);

                    if (element.tagName === 'INPUT' && element.hasAttribute('placeholder')) {
                        element.placeholder = text;
                    } else {
                        element.textContent = text;
                    }
                }
            });
        }

        // Load language on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize language support
            updateDynamicContent();

            // Listen for language changes from header
            document.addEventListener('languageChanged', function() {
                updateDynamicContent();
                updatePageTitle();
            });

            // Use cookies instead of localStorage for consistency with header.js
            const savedLang = getCookie('language', 'tk');
            updatePageTitle(savedLang);
        });

        // Cookie helper function
        function getCookie(name, defaultValue = null) {
            const cookies = document.cookie.split(';');
            for (let cookie of cookies) {
                const [key, value] = cookie.trim().split('=');
                if (key === name) return value;
            }
            return defaultValue;
        }

        // Function to update page title
        function updatePageTitle(lang = null) {
            const currentLang = lang || document.documentElement.lang || 'tk';
            const titleMap = {
                'tk': 'Agza bolmak - <?= TITLE ?>',
                'ru': 'Регистрация - <?= TITLE ?>',
                'en': 'Sign Up - <?= TITLE ?>'
            };
            document.title = titleMap[currentLang] || titleMap['tk'];
        }

        // Basic client-side validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const password = document.getElementById('password').value;

            const lang = document.documentElement.lang || 'tk';

            if (name.length < 2) {
                alert(translations[lang]?.['validation.name_min'] || 'Adyňyz azyndan 2 harp bolmaly');
                e.preventDefault();
                return;
            }

            if (!phone.match(/^\+\d{10,15}$/)) {
                alert(translations[lang]?.['validation.phone'] || 'Telefon belgi dogry formatda däl');
                e.preventDefault();
                return;
            }


            if (password.length < <?= MIN_PASSWORD_LENGTH ?>) {
                alert(translations[lang]?.['validation.password_min']?.replace('{min}', <?= MIN_PASSWORD_LENGTH ?>) || 'Parol azyndan <?= MIN_PASSWORD_LENGTH ?> harp bolmaly');
                e.preventDefault();
                return;
            }
        });

        // Auto-format phone input
        document.getElementById('phone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^\d+]/g, '');
            e.target.value = value;
        });

        // CRITICAL: Password strength validation
        function validatePasswordStrength(input) {
            const password = input.value;
            const lang = document.documentElement.lang || 'tk';
            
            // Real-time validation
            if (password.length === 0) {
                input.classList.remove('valid', 'invalid');
                input.setCustomValidity('');
            } else if (password.length < <?= MIN_PASSWORD_LENGTH ?>) {
                input.classList.remove('valid');
                input.classList.add('invalid');
                input.setCustomValidity(translations[lang]?.['validation.password_min'] || 'Too short');
            } else if (password.length > 128) {
                input.value = password.substring(0, 128);
                input.setCustomValidity('Maximum 128 characters');
            } else {
                input.classList.remove('invalid');
                input.classList.add('valid');
                input.setCustomValidity('');
            }
        }
    </script>

</body>
</html>