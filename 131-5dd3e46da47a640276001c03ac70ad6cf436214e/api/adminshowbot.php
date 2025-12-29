<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';

checkAdmin();

$botPaymentSystem = new BOTPaymentSystem($conn);
$payments = $botPaymentSystem->getTransactions();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Список платежей</title>
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="/images/apple-touch-icon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table-container {
            margin: 20px auto;
            max-width: 1200px;
        }
    </style>
</head>
<body>
    <div class="container table-container">
        <h2 class="mb-4">Список платежей от Бота</h2>

        <table class="table table-striped table-hover" style="width:100%">
            <thead class="table-dark">
                <tr>
                    <th>id</th>
                    <th>local id</th>
                    <th>inv id</th>
                    <th>summ</th>
                    <th>response</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    foreach ($payments as $payment) { ?>
                        <tr>
                            <td><?=$payment['id']?></td>
                            <td><?=$payment['local_id']?></td>
                            <td><?=$payment['inv_id']?></td>
                            <td>
                                <?php
                                if (!$botPaymentSystem->checkWithdraw($payment['id'])) {
                                    echo "⚠";
                                }

                                echo $payment['summ'];

                                ?>
                            </td>
                            <td><?=$payment['response']?></td>
                        </tr>
                    <?php
                }
                } catch (PDOException $e) {
                    echo '<tr><td colspan="9" class="text-danger">Ошибка загрузки данных: ' .
                         htmlspecialchars($e->getMessage()) . '</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>