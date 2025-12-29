<?php
require_once __DIR__ . '/lang.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
$serviceSystem = new ServiceSystem($conn);
$settingsSystem = new SettingsSystem($conn);
$paymentSystem = new PaymentSystem($conn);
$languages = $settingsSystem->getLanguages();
?>
<!-- Yandex.Metrika counter -->
<script type="text/javascript" >
   (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
   m[i].l=1*new Date();
   for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
   k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
   (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

   ym(102624651, "init", {
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true
   });
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/102624651" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->
<meta charset="UTF-8">
<link rel="stylesheet" type="text/css" href="<?= BASE_URL ?>/styles/header.css?v=<?=VERSION ?>">
<script src="<?= BASE_URL ?>/js/lang.js?v=<?=VERSION ?>"></script>
<script src="<?= BASE_URL ?>/js/header.js?v=<?=VERSION ?>"></script>
<div class="header">
        <div class="header-container">
            <a href="<?= BASE_URL ?>/" class="logo">Pully</a>
            
            <div class="lang-dropdown">
                <button class="lang-dropbtn" id="lang-toggle">
                    <img src="<?= BASE_URL ?>/images/flags/tm.svg" alt="TKM" class="flag-icon" id="current-lang-flag">
                    <span class="dropdown-arrow">▼</span>
                </button>
                <div class="lang-dropdown-content" id="lang-options">
                <?php

                foreach ($languages as $language) {
                    printf('<div class="lang-option" data-lang="%s" data-flag="%s">
                        <img src="%s" alt="%s" class="flag-icon">
                    </div>',
                    $language['code_iso'],
                    $language['image'],
                    BASE_URL . '/images/flags/' . $language['image'],
                    $language['name_en']);
                }

                ?>
                </div>
            </div>

            <!-- Currency dropdown for desktop -->
            <div class="currency-dropdown desktop-currency header-currency-selector">
                <button class="currency-dropbtn" id="currency-toggle">
                    <span id="current-currency">TMT</span>
                    <span class="dropdown-arrow">▼</span>
                </button>

                <div class="currency-dropdown-content" id="currency-options">
                    <?php
                    $currencies = $paymentSystem->getCurrencies();
                    foreach ($currencies as $currency) {
                        printf('<div class="currency-option" data-currencysymbol="%s" data-currency="%s">%s %s</div>',
                            $currency['symbol'],
                            $currency['code_iso'],
                            $currency['symbol'],
                            $currency['code_iso']
                        );
                    }
                    ?>
                </div>
            </div>

            <button class="menu-toggle" id="menu-toggle">☰</button>
            
            <div class="nav" id="mainNav">
                <div class="dropdown">
                    <a href="#" data-key="information"><?= t('information') ?> ▼</a>
                    <div class="dropdown-content">
                        <a href="<?= BASE_URL ?>/pages/oferta.html?v=<?=VERSION ?>" data-key="offer"><?= t('offer') ?></a>
                        <a href="<?= BASE_URL ?>/pages/payment-methods.html?v=<?=VERSION ?>" data-key="payment_methods"><?= t('payment_methods') ?></a>
                        <a href="<?= BASE_URL ?>/pages/privacy.html?v=<?=VERSION ?>" data-key="privacy"><?= t('privacy') ?></a>
                    </div>
                </div>
                <a href="#footer" data-key="contacts"><?= t('contacts') ?></a>
                <a href="<?=BASE_URL?>/pages/faq.php?v=<?=VERSION?>" data-key="faq_title"><?= t('faq_title') ?></a>

                <?php
                if (function_exists('isLoggedIn')):
                    if (isLoggedIn()):
                        $currentUser = getCurrentUser();
                ?>
                    <a href="<?= BASE_URL ?>/pages/profile.php" data-key="my_profile"><?= t('my_profile') ?></a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/pages/login.php" data-key="login"><?= t('login') ?></a>
                    <a href="<?= BASE_URL ?>/pages/register.php" data-key="register" style="background: #0066CC; color: white; padding: 8px 16px; border-radius: 5px; margin-left: 10px;"><?= t('register') ?></a>
                <?php
                    endif;
                endif;
                ?>
                
                <!-- Currency selector for mobile - always visible -->
                <div class="mobile-currency-selector" style="margin-top: 12px;">
                    <select id="mobile-currency-select">
                        <?php
                        $currencies = $paymentSystem->getCurrencies();
                        foreach ($currencies as $currency) {
                            echo '<option value="' . $currency['code_iso']
                            . '">' . $currency['symbol'] . ' ' . $currency['code_iso'] . '</option>';
                        }
                        ?>
                    </select>
                </div>
            </div>
        </div>
</div>