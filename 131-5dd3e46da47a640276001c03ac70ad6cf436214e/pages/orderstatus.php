<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';

$invId = isset($_GET['id']) ? intval($_GET['id']) : -1;
if (!ctype_digit($invId) || strlen($invId) < 10) {
    $invId = -1;
}


$paymentSystem = new PaymentSystem($conn);


$transaction = $paymentSystem->getTransaction($invId) ?? null;

// Статусные тексты
$statusInfo = [
    'pending' => [
        'emoji' => '⏳😊',
        'title' => 'Töleg işlenýär',
        'description' => 'Tölegiňiz häzirki wagtda işlemäge garaşylýar.',
        'class' => 'pending',
    ],
    'completed' => [
        'emoji' => '✅😄',
        'title' => 'Töleg üstünlikli geçirildi',
        'description' => 'Töleg üstünlikli kabul edildi. Sag boluň!',
        'class' => 'success',
    ],
    'failed' => [
        'emoji' => '❌😞',
        'title' => 'Töleg şowsuz boldy',
        'description' => 'Bagyşlaň, tölegiňiz amala aşyrylyp bilinmedi.',
        'class' => 'failed',
    ],
    'completed_returned' => [
        'emoji' => '🔄',
        'title' => 'Töleg yzyna gaýtaryldy',
        'description' => 'Töleg üstünlikli geçirilýärdi, ýöne soň yzyna gaýtaryldy.',
        'class' => 'returned',
    ],
    'completed_warning' => [
        'emoji' => '⚠️',
        'title' => 'Duýduryş bilen tamamlandy',
        'description' => 'Töleg ýerine ýetirildi, ýöne birnäçe duýduryş ýüze çykdy.',
        'class' => 'warning',
    ],
];
?>
<!doctype html>
<html lang="tk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sargyt ýagdaýy</title>
  <style>
    body {
      margin: 0;
      background: #f5f7fb;
      font-family: Arial, sans-serif;
      color: #111827;
    }
    .container {
      max-width: 560px;
      margin: 40px auto;
      background: white;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.06);
      border: 1px solid #e5e7eb;
      padding: 24px;
    }
    .logo {
      display: block;
      max-width: 120px;
      margin: 0 auto 12px auto;
    }
    .status-badge {
      display: inline-block;
      padding: 6px 12px;
      border-radius: 999px;
      font-weight: bold;
      font-size: 12px;
      color: white;
      margin-bottom: 16px;
    }
    .success { background: #16a34a; }
    .pending { background: #f59e0b; }
    .failed { background: #dc2626; }
    .returned { background: #4b5563; }
    .warning { background: #facc15; color: black; }
    .title {
      font-size: 22px;
      font-weight: bold;
      text-align: center;
      margin-bottom: 12px;
    }
    .info {
      background: #f9fafb;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      padding: 16px;
      margin: 16px 0;
    }
    .info-row {
      display: flex;
      justify-content: space-between;
      margin: 6px 0;
      font-size: 14px;
    }
    .btn {
      display: inline-block;
      background: linear-gradient(90deg,#0066cc,#00aa44);
      color: white;
      padding: 12px 20px;
      border-radius: 999px;
      text-decoration: none;
      font-weight: bold;
      margin-top: 12px;
      box-shadow: 0 4px 12px rgba(0, 102, 204, 0.2);
    }
    .print-btn {
      background: #374151;
      margin-left: 10px;
    }
    .footer {
      text-align: center;
      margin-top: 24px;
      font-size: 13px;
      color: #6b7280;
    }

    @media print {
      .btn, .footer {
        display: none;
      }
      body {
        background: white;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <img src="https://pully.ru/images/logo/pully500.png" alt="Pully" class="logo">

  <?php if (!$transaction): ?>
    <div class="title">😕 Sargyt tapylmady</div>
    <p style="text-align:center;">Sargyt boýunça maglumat tapylmady.</p>
  <?php else:
      $s = $statusInfo[$transaction['status']] ?? $statusInfo['pending'];
  ?>
    <center><div class="status-badge <?= $s['class'] ?>">Pully</div></center>
    <div class="title"><?= $s['emoji'] ?> <?= $s['title'] ?></div>
    <p style="text-align:center; font-size:14px; color:#374151;"><?= $s['description'] ?></p>

    <div class="info">
      <div class="info-row">
        <span><b>Sargyt belgisi:</b></span>
        <span>#<?= $invId ?></span>
      </div>
      <div class="info-row">
        <span><b>Mukdar:</b></span>
        <span><?= $transaction['summ_manat'] ?> TMT</span>
      </div>
      <div class="info-row">
        <span><b>Telefon belgisi::</b></span>
        <span><?= $transaction['turkmen_phone'] ?></span>
      </div>
      <div class="info-row">
        <span><b>Ýagdaý:</b></span>
        <span><?= $statusInfo[$transaction['status']]['title'] ?></span>
      </div>
      <div class="info-row">
        <span><b>Sene:</b></span>
        <span><?= $transaction['payment_date'] ?></span>
      </div>
    </div>

    <div style="text-align:center;">
      <a href="/" class="btn">Baş sahypa geç</a>
      <a href="download_check.php?id=<?= $invId ?>" class="btn print-btn" download>Kwitansiýany ýükläp al ⬇️</a>
    </div>
  <?php endif; ?>

  <div class="footer">
    Söýgi bilen, <b>Pully topary</b> ❤️<br>
    © <?= date("Y") ?> Pully. Ähli hukuklar goralan.
  </div>
</div>

</body>
</html>
