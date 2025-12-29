<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';

checkAdmin();

$paymentSystem = new PaymentSystem($conn);
$serviceSystem = new ServiceSystem($conn);
$variables = $paymentSystem->getTransactions();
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
        .status-pending { color: orange; }
        .status-completed { color: green; }
        .status-failed { color: red; }
    </style>
</head>
<body>
    <div class="container table-container">
        <h2 class="mb-4">Список платежей</h2>

        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Телефон клиента</th>
                    <th>Туркменский телефон</th>
                    <th>Сумма (манат)</th>
                    <th>Сервис</th>
                    <th>ID инвойса</th>
                    <th>Сумма к оплате</th>
                    <th>Дата платежа</th>
                    <th>Статус</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    foreach ($variables as $row) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['user_phone']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['turkmen_phone']) . '</td>';
                        echo '<td>' . number_format($row['summ_manat'], 2) . '</td>';
                        echo '<td>' . htmlspecialchars($serviceSystem->getService($row['service'])['name_tk']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['inv_id']) . '</td>';
                        echo '<td>' . number_format($row['out_summ'], 2) . '</td>';
                        echo '<td>' . htmlspecialchars($row['payment_date']) . '</td>';
                        echo '<td class="status-' . htmlspecialchars($row['status']) . '">' .
                             htmlspecialchars($row['status']) . '</td>';
                        echo '</tr>';
                    }
                } catch (PDOException $e) {
                    echo '<tr><td colspan="9" class="text-danger">Ошибка загрузки данных: ' .
                         htmlspecialchars($e->getMessage()) . '</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>