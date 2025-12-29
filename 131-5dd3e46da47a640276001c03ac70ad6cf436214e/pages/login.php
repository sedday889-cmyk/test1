<?php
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
$success = false;

// Handle form submission
if (isPostRequest()) {
    $formData = [
        'phone' => $_POST['phone'] ?? '',
        'password' => $_POST['password'] ?? ''
    ];

    // Validate form data
    $validation = validateLoginForm($formData);

    if ($validation['valid']) {
        // Login user
        $userSystem = new UserSystem($conn);
        $result = $userSystem->loginUser(
            $validation['data']['phone'],
            $validation['data']['password']
        );

        if ($result['success']) {
            // Redirect to profile or intended page
            $redirectUrl = $_GET['redirect'] ?? BASE_URL . '/pages/profile.php';
            header("Location: " . $redirectUrl);
            exit();
        } else {
            if (isset($result['requires_verification']) && $result['requires_verification']) {
                // Redirect to verification page
                header("Location: " . BASE_URL . "/pages/verify.php");
                exit();
            } else {
            $errors['general'] = $result['error'];
            }
        }
    } else {
        $errors = $validation['errors'];
    }
}
?>

<!DOCTYPE html>
<html lang="tk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş - <?= TITLE ?></title>
    <meta name="theme-color" content="#0066CC">
    <link rel="icon" href="<?= BASE_URL ?>/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="<?= BASE_URL ?>/favicon.ico" type="image/x-icon">
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/favicon.png">
    <link rel="apple-touch-icon" href="<?= BASE_URL ?>/images/apple-touch-icon.png">
    <link rel="stylesheet" href="<?= BASE_URL ?>/styles/main.css?v=<?=VERSION ?>">
    <style>
        .auth-container {
            max-width: 450px;
            margin: 80px auto;
            padding: 40px;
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

        .auth-header p {
            color: #666;
            font-size: 16px;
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
            padding: 15px;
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

        .general-error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }

        .btn-primary {
            width: 100%;
            padding: 15px;
            background: #0066CC;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background: #0052a3;
        }

        .btn-primary:active {
            background: #004080;
        }

        .auth-links {
            text-align: center;
            margin-top: 30px;
        }

        .auth-links a {
            color: #0066CC;
            text-decoration: none;
            font-weight: 500;
        }

        .auth-links a:hover {
            text-decoration: underline;
        }

        .divider {
            margin: 20px 0;
            text-align: center;
            color: #666;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #ddd;
        }

        .divider span {
            background: #fff;
            padding: 0 15px;
        }

        .form-note {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .auth-container {
                margin: 20px;
                padding: 25px;
            }

            .auth-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

    <?php include(__DIR__ . '/../includes/header.php') ?>

    <div class="auth-container">
        <div class="auth-header">
            <h1 data-key="login.title">Giriş</h1>
            <p data-key="login.subtitle">Öz hasabyňyza giriň</p>
        </div>

        <?php if (isset($errors['general'])): ?>
            <div class="general-error" data-key="<?=htmlspecialchars($errors['general'])?>">
                <?= htmlspecialchars($errors['general']) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group <?= isset($errors['phone']) ? 'error' : '' ?>">
                <label for="phone" data-key="login.phone_label">Telefon belgiňiz</label>
                <input type="tel" id="phone" name="phone"
                       data-key="login.phone_placeholder"
                       placeholder="+7 yada +993 bilen başlaýan belgi"
                       value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                       required autofocus>
                <div class="form-note" data-key="login.phone_note">
                    Hasabyny döredeniňizdäki telefon belgini ulanyň
                </div>
                <?php if (isset($errors['phone'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['phone']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group <?= isset($errors['password']) ? 'error' : '' ?>">
                <label for="password" data-key="login.password_label">Parol</label>
                <input type="password" id="password" name="password"
                       data-key="login.password_placeholder"
                       placeholder="Parolyňyzy giriziň" 
                       maxlength="128"
                       required>
                <?php if (isset($errors['password'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['password']) ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-primary" data-key="login.submit_btn">
                Giriş et
            </button>
        </form>

        <div class="auth-links">
            <p><a href="<?= BASE_URL ?>/pages/forgot-password.php" data-key="login.forgot_password">Parolymy ýatdan çykardym</a></p>

            <div class="divider">
                <span data-key="login.or">ýa-da</span>
            </div>

            <p data-key="login.no_account">Hasabyňyz ýokmy?</p>
            <a href="<?= BASE_URL ?>/pages/register.php" data-key="login.register_link">Agza bolyň</a>
        </div>
    </div>

    <?php include(__DIR__ . '/../includes/footer.php') ?>



    <script>
        // Update dynamic content with translations
        function updateDynamicContent() {
            const lang = document.documentElement.lang || 'tk';

            // Update all elements with data-key attributes
            document.querySelectorAll('[data-key]').forEach(element => {
                const key = element.getAttribute('data-key');
                if (translations[lang] && translations[lang][key]) {
                    if (element.tagName === 'INPUT' && element.hasAttribute('placeholder')) {
                        element.placeholder = translations[lang][key];
                    } else {
                        element.textContent = translations[lang][key];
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
                'tk': 'Giriş - <?= TITLE ?>',
                'ru': 'Вход - <?= TITLE ?>',
                'en': 'Login - <?= TITLE ?>'
            };
            document.title = titleMap[currentLang] || titleMap['tk'];
        }

        // Basic client-side validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const phone = document.getElementById('phone').value.trim();
            const password = document.getElementById('password').value;

            if (!phone.match(/^\+\d{10,15}$/)) {
                const lang = document.documentElement.lang || 'tk';
                alert(translations[lang]?.['login.phone_error'] || 'Telefon belgi dogry formatda däl');
                e.preventDefault();
                return;
            }

            if (password.length < 1) {
                const lang = document.documentElement.lang || 'tk';
                alert(translations[lang]?.['login.password_required'] || 'Parol hökmany');
                e.preventDefault();
                return;
            }
        });

        // Auto-format phone input
        document.getElementById('phone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^\d+]/g, '');
            e.target.value = value;
        });

        // Show password toggle (optional enhancement)
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
        }
    </script>

</body>
</html>