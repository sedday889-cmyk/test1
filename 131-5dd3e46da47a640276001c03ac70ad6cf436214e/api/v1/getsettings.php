<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/apihelper.php';


$paymentSystem = new PaymentSystem($conn);
$serviceSystem = new ServiceSystem($conn);
$settingsSystem = new SettingsSystem($conn);
$apiHelper = new ApiHelper($conn);
$langCode = $settingsSystem->getLang($_GET['lang']);


$settings = array();
$showPopup = true;

//$settings['support']['phone'] = PHONE_NUMBER;
$settings['support']['whatsapp'] = 'https://wa.me/' . PHONE_NUMBER;
$settings['support']['telegram'] = 'https://t.me/' . TELEGRAM_SUPPORT;
$settings['support']['telegram_channel'] = 'https://t.me/' . TELEGRAM_CHANNEL;

$languages = $settingsSystem->getLanguages();

$currencies = $paymentSystem->getCurrencies();
foreach ($currencies as $currency) {
    $buff = array();
    $buff['id'] = $currency['id'];
    $buff['name'] = $currency['name_' . $langCode];
    $buff['symbol'] = $currency['symbol'];
    $buff['code_iso'] = $currency['code_iso'];
    $settings['currencies'][] = $buff;
}

foreach ($languages as $language) {
    $buff = array();
    $buff['id'] = $language['id'];
    $buff['name'] = $language['name_' . $langCode];
    $buff['image'] = "https://" . $_SERVER['SERVER_NAME'] . '/images/flags/' . $language['image'];
    $buff['code_iso'] = $language['code_iso'];
    $settings['languages'][] = $buff;
}


$settings['show_popup'] = $showPopup;
if ($showPopup) {
    $buff = array();
    $buff['title_tk'] = 'Gowy habar! 🎊';
    $buff['title_ru'] = 'Хорошая новость! 🎊';
    $buff['title_en'] = 'Good News! 🎊';
    $buff['message_tk'] = 'Biziň bilen gazan — dostlaryňy çagyryp, hersinden 5 manat gazan!';
    $buff['message_ru'] = 'Зарабатывай с нами — приглашай друзей и получай по 5 манат за каждого!';
    $buff['message_en'] = 'Earn with us — invite your friends and get 5 Manat for each one!';

    $settings['popup']['title'] = $buff['title_' . $langCode];
    $settings['popup']['message'] = $buff['message_' . $langCode];
    $settings['popup']['link'] = 'https://t.me/pullyru/6';
}



$apiHelper->showSuccess($settings);
?>