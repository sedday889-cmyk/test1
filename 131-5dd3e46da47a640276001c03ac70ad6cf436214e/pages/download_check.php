<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/ven/vendor/autoload.php'; #local C:/OSPanel /home/a1135712

$invId = isset($_GET['id']) ? intval($_GET['id']) : -1;
if (!ctype_digit($invId) || strlen($invId) < 10) {
    $invId = -1;
}

$paymentSystem = new PaymentSystem($conn);
$transaction = $paymentSystem->getTransaction($invId) ?? null;

if (!$transaction) {
    die('Sargyt tapylmady.');
}

// Статусные тексты
$statusInfo = [
    'pending' => [
        'title' => 'Töleg işlenýär'
    ],
    'completed' => [
        'title' => 'Töleg üstünlikli geçirildi'
    ],
    'failed' => [
        'title' => 'Töleg şowsuz boldy'
    ],
    'completed_returned' => [
        'title' => 'Töleg yzyna gaýtaryldy'
    ],
    'completed_warning' => [
        'title' => 'Duýduryş bilen tamamlandy'
    ],
];

$mpdf = new \Mpdf\Mpdf([
    'default_font' => 'dejavusans',
    'format' => 'A5',
    'orientation' => 'P',
]);

$html = '
<h2 style="text-align:center; font-family:Arial;">Pully töleg resminamasy</h2>
<table style="width:100%; font-family:Arial; font-size:14px;" cellpadding="8">
    <tr><td><strong>Sargyt belgisi:</strong></td><td>#' . $invId . '</td></tr>
    <tr><td><strong>Telefon belgisi:</strong></td><td>' . $transaction['turkmen_phone'] . '</td></tr>
    <tr><td><strong>Mukdar:</strong></td><td>' . $transaction['summ_manat'] . ' TMT</td></tr>
    <tr><td><strong>Ýagdaý:</strong></td><td>' . ucfirst(str_replace('_', ' ', $statusInfo[$transaction['status']]['title'])) . '</td></tr>
    <tr><td><strong>Sene:</strong></td><td>' . $transaction['payment_date'] . '</td></tr>
</table>
<p style="margin-top:30px; font-size:12px; text-align:center; font-family:Arial;">Söýgi bilen, Pully topary ❤️</p>';

$mpdf->WriteHTML($html);

// Заголовки для скачивания
$filename = "receipt_{$invId}.pdf";
$mpdf->Output($filename, \Mpdf\Output\Destination::DOWNLOAD);
exit;