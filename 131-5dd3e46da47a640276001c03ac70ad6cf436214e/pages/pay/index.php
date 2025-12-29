<?php
// Управление сессиями должно быть первым, до любого HTML вывода
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/session_manager.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/user_functions.php';

// Запускаем безопасную сессию если функции доступны
if (function_exists('startSecureSession')) {
    startSecureSession();
}

// Проверяем, что параметр передан
if (!isset($_GET['service'])) {
    header("Location: /");
    exit();
}

// Валидируем как число
$service = filter_var($_GET['service'], FILTER_VALIDATE_INT);
if ($service === false) {
    header("Location: /");
    exit();
}


$paymentSystem = new PaymentSystem($conn);
$userSystem = new UserSystem($conn);
$serviceSystem = new ServiceSystem($conn);
$serviceRes = $serviceSystem->getService($service);
$currentUser = null;
$balance = 0.00;
if (function_exists('isLoggedIn') && isLoggedIn()) {
    $currentUser = getCurrentUser();
    $balance = $userSystem->getUserBalance($currentUser['id']);
}

?>

<!DOCTYPE html>
<html lang="tk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= TITLE ?></title>
    <meta name="theme-color" content="#0066CC">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
    <!-- Для современных браузеров (PNG/SVG) -->
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="apple-touch-icon" href="/images/apple-touch-icon.png">
    <link rel="stylesheet" href="styles.css?v=<?=VERSION ?>">
</head>
<body>

    <?php include($_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'); ?>

    <div class="container">
        <h1 id="operatorName" data-key="operators.names.<?=$service?>"></h1>

        <?php if (!isLoggedIn()): ?>
            <!-- Optional Login Prompt (Non-Intrusive) -->
            <div class="auth-prompt" style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 15px; margin-bottom: 20px; text-align: center; font-size: 14px;">
                <p style="margin: 0; color: #6c757d;">
                    <span data-key="auth_prompt.optional">💡 Giriş edeniňizden soň balansyňyz bilen töleg edip, bonus alyp bilersiňiz</span>
                    <a href="<?= BASE_URL ?>/pages/login.php?redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>" style="color: #0066CC; text-decoration: none; margin-left: 5px;" data-key="auth_prompt.login_link">Giriş et</a>
                </p>
            </div>
        <?php endif; ?>


        <form id="paymentForm" action="/pages/pay/payprogress.php" method="POST">
            <input type="hidden" id="user_balance" value="<?=$balance?>">
            <?php
            if (function_exists('isLoggedIn')):
                if (isLoggedIn()):?>
            <div class="form-group" style="display: none;">
                <label data-key="phone_label_own" for="phone_own">Öz Telefon belgiňiz:</label>
                <input type="text" id="phone_own" name="phone_own" data-key="phone_placeholder_own" placeholder="+7" maxlength="14" value="<?=$currentUser['phone']?>">
            </div>
            <?php  else:?>
            <div class="form-group">
                <label data-key="phone_label_own" for="phone_own">Öz Telefon belgiňiz:</label>
                <input type="text" id="phone_own" name="phone_own" data-key="phone_placeholder_own" placeholder="+7" maxlength="14"
                 required>
            </div>
        <?php      endif;
            endif;
            ?>

            <?php if ($serviceRes['name_en'] === 'Turkmen Telecom'): ?>
            <div class="form-group">
                <label data-key="region" for="region">Regionyňyz:</label>
                <select name="region" id="region-select" class="region-select">
                    <option data-key="region_select" value="" selected disabled>Regiony saýlaň</option>
                    <?php foreach ($serviceSystem->getCities() as $value) {
                        echo ('<option value="' . $value['code'] . '">' . $value['name_' . getLang()] . ' ' . $value['code'] .
                        '</option>');
                    }  ?>
                </select>
            </div>
            <?php endif; ?>

            <div class="form-group">
                <?php if ($serviceRes['name_en'] === 'Turkmen Telecom'): ?>
                <label data-key="phone_home_label_to_pay" for="phone">Pul salynmaly öý telefon belgi:</label>
                <input type="text" id="phone" name="phone" placeholder="12345" maxlength="12" required>
                <?php else: ?>
                <label data-key="phone_label_to_pay" for="phone">Pul salynmaly telefon belgi:</label>
                <input type="text" id="phone" name="phone" data-key="phone_placeholder" placeholder="+993" maxlength="12" required>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label data-key="amount_label" for="amount">Mukdar (TMT):</label>
                <input type="number" id="amount" name="amount" data-key="amount_placeholder" placeholder="Mukdary giriziň" required>
                <h3 id="warning_minimum" data-key="minimum_pay" style="font-size: 10px; margin: 5px; color: red;" hidden>Azyndan 100 rubl bolmaly</h3>
            </div>

            <div class="agreement-container">
              <label class="agreement-checkbox">
                <input type="checkbox" name="agreement">
                <span class="checkmark"></span>
                <span class="agreement-text" data-key="agreement_text">Men şertnamanyň şertlerine razylaşýaryn</span>
              </label>
            </div>

            <input type="hidden" id="form-currency" name="currency" value="RUB">
            <input type="hidden" name="service" id="serviceId" value="<?=$service ?>">
            <input type="hidden" id="paymentMethod" name="payment_method" value="">
            <input type="hidden" id="userEmail" name="user_email" value="">
            

            <div class="payment-buttons-container">
                <button type="submit" class="btn-pay-main" id="submitBtn">
                    <span data-key="replenish_btn" id="submitBtnText">Töle</span>
                </button>

                <button value="yes" type="submit" class="btn-pay-bonus" id="bonusBtn" 
                <?php if ($balance <= 0):?> style="display:none"<?php endif; ?>>
                    <span data-key="pay_from_balance_btn" id="bonusBtnText">Balansdan töle</span>
                    <span class="bonus-badge" id="percentText">0%</span>
                    <span class="glare"></span>
                </button>
            </div>
        </form>
    </div>

    <?php include($_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'); ?>

    <script src="index.js?v=<?=VERSION ?>"></script>
    <!-- Выбор способа оплаты -->
    <div id="paymentMethodModal" class="modal-hidden">
      <div class="modal-content">
        <h3 class="modal-title" data-key="choose_payment_type">Töleg usulyny saýlaň</h3>

        <input type="email" id="emailInput" data-key="email_placeholder" placeholder="E-poçtaňyzy giriziň" class="email-field" required>

        <div class="modal-options">
            <?php

            $paymentMethods = $paymentSystem->getPaymentMethods();

            foreach ($paymentMethods as $method) {
                printf('<button class="method-btn" data-method="%s">
            <img src="/images/%s" alt="%s" class="method-icon"> 
            <p data-key="%s">%s</p>
          </button>',
                $method['name_en'],
                $method['image'],
                $method['name_en'],
                $method['name_en'],
                $method['name_' . getLang()]);
            }
            ?>
                
        </div>
      </div>
    </div>

</body>
</html>