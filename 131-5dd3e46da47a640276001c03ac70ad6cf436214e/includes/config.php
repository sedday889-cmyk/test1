<?php
require_once 'config_real.php';
define('ROOT_PATH', realpath(dirname(__FILE__)));

// Dynamic BASE_URL detection for local development
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

define('BASE_URL', $protocol . '://' . $host);
define('TITLE_TM', 'Pully - TMCELL we WiFi (AŞTU, Türkmen Telecom) tölegi daşary ýurtdan onlaýn');
define('DESCRIPTION_TM', 'Pully.ru - TMCELL we WiFi (AŞTU, Türkmen Telecom) üçin daşary ýurtdan töleg. Kartlardan (Visa/Mastercard), elektron gapjykdan şol wagdyň özünde. 24/7.');
define('TITLE_RU', 'Pully - Пополнение TMCELL и WiFi (АШТУ, Туркмен Телеком) из-за границы онлайн');
define('DESCRIPTION_RU', 'Pully.ru — пополнение TMCELL и WiFi (АШТУ, Туркмен Телеком) для Туркменистана из-за границы. Мгновенные переводы с карт (Visa/Mastercard), электронных кошельков. 24/7.');
define('TITLE', 'Pully - TMCELL we WiFi (AŞTU, Türkmen Telecom) tölegi daşary ýurtdan onlaýn');
define('PHONE_NUMBER', '+79534062524');
define('TELEGRAM_CHANNEL', 'pullyru');
define('TELEGRAM_SUPPORT', 'pully_support');
define('BASHLYK_USER', 't9tzvZLks'); //only alphabet
define('BASHLYK_PASS', 'eWD8|*B?3Sa3');
define('BAHBIT_TOKEN', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpZCI6OTc0NywidXNlcm5hbWUiOiI5NTAxIiwibm93IjoxNzQ4NTg4NzQyNjAyfQ.y3hOjad32AaxF7jfMlFkCaw22OTR3y3w-O0s8nAi9yU');
define('VERSION', '1.2.1');
define('FREEKASSA_ID', '64383');
define('FREEKASSA_API', '7d38a046f32329cc548e781f76ccbcf5');
define('FREEKASSA_KEY1', 'kW)O0])UgV?A(k}');
define('FREEKASSA_KEY2', '(I9]w-I.w!r9BD4');
define('SAFON_CLIENT_ID', 'afa85654-91a4-4f26-8441-7286f3cf98f0');
define('SAFON_CLIENT_SECRET', 'b601df717db886d49edd0b102dde028743132124bd06a76d4d246c7d0270c6f3');
define('MRH_LOGIN', 'pully.ru');
define('MRH_PASS1', 'DJ1Ho47VI7EKPh5MarBB');
define('MRH_PASS2', 'cll7ndEuiFf313U1vKJL');
define('IS_TEST', 0);
define('MIN_RUB', 10);
//define('MRH_PASS1', 'KCJP31xp6bEu2dPRXWT2'); #fortest
//define('MRH_PASS2', 'V87CGkBvMURPh88ZcV3e'); #fortest

// Session configuration
define('SESSION_TIMEOUT',  60 * 60 * 24 * 30); // 1 day in seconds
define('SESSION_REGENERATE_INTERVAL', 300); // 5 minutes

// User authentication settings
define('MIN_PASSWORD_LENGTH', 6);
define('DEFAULT_REFERRAL_BONUS', 5.00); // TMT bonus for referrals
define('DEFAULT_REFERRAL_BONUS_OWNER', 20.00); // TMT bonus for referrals
define('EXCHANGE_RATE_TMT', 19.60); // TMT exchange
define('NICKNAME_CHANGE_ALLOWED', true); // One-time nickname change

// Plusofon Flash Call API settings
define('PLUSOFON_ACCESS_TOKEN', 'y9r6iYv50aZuYRJmdpXAQjOuryEMgK9M'); // Plusofon TOKEN
define('PLUSOFON_CLIENT_KEY', '10553'); // Replace with your actual client key
define('PLUSOFON_API_URL', 'https://restapi.plusofon.ru/api/v1/flash-call'); // Plusofon API base URL
define('VERIFICATION_TIMEOUT', 300); // 5 minutes for verification timeout

// Auto-generated popup settings
define('POPUP_ENABLED', false);
// Development mode - bypasses external API for testing
define('DEVELOPMENT_MODE', false); // Set to true for development debugging
define('BYPASS_PHONE_VERIFICATION', false); // Set to true to skip verification entirely for testing

// Popup system settings
define('DEFAULT_POPUP_ENABLED', false); // Default popup state