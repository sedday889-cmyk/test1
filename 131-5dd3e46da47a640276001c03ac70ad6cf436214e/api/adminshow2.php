<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db_connect.php';

checkAdmin();

$paymentSystem = new PaymentSystem($conn);
$serviceSystem = new ServiceSystem($conn);
$botPaymentSystem = new BOTPaymentSystem($conn);
$variables = $paymentSystem->getCompletedTransactions();
$statuses = $paymentSystem->getEnumValuesFromStatus();


$response = $botPaymentSystem->getBalance()['response'];
$data = json_decode($response, true);
$balance = $data['data']['extras']['balance'] ?? $response;
$dataPoints = $paymentSystem->getTransactionsInMonthForGraph();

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
        .verify-btn {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 
                background-color 0.3s ease, 
                transform 0.2s ease,
                box-shadow 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        /* Стиль для "Непроверено" (красный) */
        .verify-btn[data-verified="0"] {
            background-color: #ff6b6b;
            color: white;
        }
        
        /* Стиль для "Проверено" (зеленый) */
        .verify-btn[data-verified="1"] {
            background-color: #51cf66;
            color: white;
        }
        
        /* Эффект при наведении */
        .verify-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        /* Эффект при нажатии */
        .verify-btn:active {
            transform: scale(0.95);
        }
        /* Стиль для спиннера загрузки */
        .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .status-select {
            padding: 5px;
            border-radius: 4px;
            border: 1px solid #ddd;
            cursor: pointer;
            transition: all 0.3s;
        }
        .status-select:focus {
            outline: none;
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        .status-pending { background-color: rgba(255, 165, 0, 0.1); }
        .status-completed { background-color: rgba(0, 250, 0, 0.3); }
        .status-completed_warning { background-color: rgba(250, 250, 0, 0.3); }
        .status-failed { background-color: rgba(255, 0, 0, 0.1); }
        .warning_text {
            color: #CCCC00;
        }
    </style>
     <script src="/js/canvasjs.min.js"></script>
     <script>
        window.onload = function() {
            var chart = new CanvasJS.Chart("chartContainer", {
                animationEnabled: true,
                theme: "light2",
                title: {
                    text: "Сумма транзакций за последние 30 дней"
                },
                axisX: {
                    title: "Дата",
                    labelFormatter: function(e) {
                        return e.label || "";
                    }
                },
                axisY: {
                    title: "Сумма (манат)",
                    includeZero: true
                },
                toolTip: {
                    content: "{label}: {y} манат"
                },
                data: [{
                    type: "column",
                    dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
                }]
            });
            chart.render();
        };
    </script>
</head>
<body>
    <div class="container table-container">
        <center>
            <h2 class="mb-4">Список платежей.</h2>
            <h5 class="mb-4">баланс <?=$balance/100?> манат</h5>
            <div id="chartContainer" style="height: 400px; width: 100%;"></div>
        </center>
        
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Сервис</th>
                    <th>Телефон</th>
                    <th>манат</th>
                    <th>отправил</th>
                    <th>телефон</th>
                    <th>ID</th>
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
                        echo '<td><img height="50px" src="/images/' . htmlspecialchars($serviceSystem->getService($row['service'])['logo']) . '"?></td>';
                        echo '<td>';
                        if ($row['status'] == 'completed_warning') echo '⚠️';
                        if ($row['status'] == 'completed_returned') echo '↩️';
                        echo htmlspecialchars(str_replace(' ', '', $row['turkmen_phone']));
                        echo '</td>';
                        echo '<td>' . number_format($row['summ_manat'], 2) . '</td>';?>
                        <td>
                            <button class="verify-btn" 
                                data-transaction-id="<?= $row['inv_id'] ?>" 
                                data-verified="<?= $row['admin_check'] ? '1' : '0' ?>">
                                <?= $row['admin_check'] ? '✓' : '✗' ?>
                            </button>
                        </td>
                        <?php
                        echo '<td>' . htmlspecialchars($row['user_phone']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['inv_id']) . '</td>';
                        echo '<td>' . number_format($row['out_summ'], 2) . '</td>';
                        echo '<td>' . htmlspecialchars($row['payment_date']) . '</td>';
                        /*echo '<td> <p class="status-' . htmlspecialchars($row['status']) . '">' . 
                             htmlspecialchars($row['status']) . '</td>';
                        echo '</p></tr>';*/?>
                        <td>
                            <select class="status-select form-select form-select-sm" 
                                    data-transaction-id="<?= $row['inv_id'] ?>"
                                    style="width: 120px;">
                                <?php foreach ($statuses as $value): ?>
                                        <option value="<?= $value ?>" 
                                            <?= $row['status'] == $value ? 'selected' : '' ?>
                                            class="status-<?= $value ?>">
                                            <?= $value ?>
                                        </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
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
        <script type="text/javascript">
        $(document).ready(function() {

        $('.verify-btn').click(function() {
            const button = $(this);
            const transactionId = button.data('transaction-id');
            const isVerified = button.data('verified') === 1;
            console.log(button.data('verified'));
            console.log(isVerified);
            
            // Анимация загрузки (на время запроса)
            button.html('<div class="spinner"></div>');
            button.css('background-color', '#adb5bd'); // Серый цвет на время загрузки
            
            $.ajax({
                url: 'admincheckchange.php',
                method: 'POST',
                data: {
                    '<?=BASHLYK_USER?>' : '<?=BASHLYK_PASS?>',
                    transaction_id: transactionId,
                    verify: !isVerified ? '1' : '0'
                },
                success: function(response) {
                    if (response.success) {
                        // Плавное изменение состояния
                        const newVerifiedState = !isVerified;
                        button.data('verified', newVerifiedState ? 1 : 0);

                        // Меняем цвет и иконку с анимацией
                        button.css('background-color', newVerifiedState ? '#51cf66' : '#ff6b6b');
                        button.html(newVerifiedState ? '✓' : '✗');
                        
                        // Добавляем "прыгающий" эффект
                        button.css('transform', 'scale(1.1)');
                        setTimeout(() => {
                            button.css('transform', 'scale(1)');
                        }, 200);
                    } else {
                        button.html(isVerified ? '✓' : '✗'); // Возвращаем прежнюю иконку
                        button.css('background-color', isVerified ? '#51cf66' : '#ff6b6b');
                        alert('Ошибка: ' + (response.message || 'Неизвестная ошибка'));
                    }
                },
                error: function() {
                    button.html(isVerified ? '✓' : '✗');
                    button.css('background-color', isVerified ? '#51cf66' : '#ff6b6b');
                    alert('Ошибка соединения с сервером');
                }
            });
        });

        // Обработка изменения статуса
        $('.status-select').change(function() {
            const select = $(this);
            const transactionId = select.data('transaction-id');
            const newStatus = select.val();
            
            // Блокируем select на время запроса
            select.prop('disabled', true);
            
            $.ajax({
                url: 'statuschange.php',
                method: 'POST',
                data: {
                    '<?=BASHLYK_USER?>' : '<?=BASHLYK_PASS?>',
                    transaction_id: transactionId,
                    status: newStatus
                },
                success: function(response) {
                    if (response.success) {
                        // Обновляем стиль строки
                        select.closest('tr').find('td').removeClass (function (index, className) {
                            return (className.match (/(^|\s)status-\S+/g) || []).join(' ');
                        }).addClass('status-' + newStatus);

                        // Визуальный feedback
                        select.css('border-color', '#28a745');
                        setTimeout(() => select.css('border-color', '#ddd'), 1000);
                    } else {
                        alert('Ошибка: ' + (response.message || 'Не удалось обновить статус'));
                        select.val(select.data('prev-value')); // Возвращаем предыдущее значение
                    }
                },
                error: function() {
                    alert('Ошибка соединения с сервером');
                    select.val(select.data('prev-value'));
                },
                complete: function() {
                    select.prop('disabled', false);
                }
            });
        });

        // Сохраняем начальное значение для возможного отката
        $('.status-select').each(function() {
            $(this).data('prev-value', $(this).val());
        });
    });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>