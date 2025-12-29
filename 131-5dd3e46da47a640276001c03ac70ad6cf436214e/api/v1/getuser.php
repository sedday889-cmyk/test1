<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/user_functions.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/apihelper.php';


$userSystem = new UserSystem($conn);
$apiHelper = new ApiHelper($conn);

$user = $userSystem->getUserFromToken($apiHelper->getBearerToken());

if (!$user) {
    $apiHelper->showError('user_not_found');
    exit;
}

$print = array();
$print['name'] = $user['name'];
$print['phone'] = $user['phone'];
$print['nickname'] = $user['nickname'];
$print['balance'] = $user['balance'];
$print['nickname_changed'] = $user['nickname_changed'];
$print['created_at'] = $user['created_at'];
$print['ref_by'] = $user['ref_by'];
$print['ref'] = $userSystem->getReferralStats($user['id']);
$print['ref_link'] = '📲 Saýt arkaly TMCELL we WiFi töleglerini daşary ýurtdan derrew geçir!
            💳 Tölegler Bank karty arkaly 24/7.
            🎁 Registrasiýa bol we ilkinji tölegiňde ' . $print['ref_bonus'] . ' manat bonus al!
            Meniň salgym: https://pully.ru/pages/ref.php?ref=' . $print['nickname'];
$print['ref_text'] = 'Bu linki dostlaryňyza iberiň. Olar agza bolanda size 20 manat olara 5 manat beriler!';


$apiHelper->showSuccess($print);

?>