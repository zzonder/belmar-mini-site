<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    

<div class="container">
<h1>Статусы лидов</h1>

<?php
$date_from = $_POST['date_from'] ?? $_GET['date_from'] ?? '';
$date_to   = $_POST['date_to'] ?? $_GET['date_to'] ?? '';
?>

<form method="post">
    <input type="date" name="date_from" value="<?= htmlspecialchars($date_from) ?>" required>
    <input type="date" name="date_to" value="<?= htmlspecialchars($date_to) ?>" required>
    <button type="submit">Показать</button>
</form>

<br>

<table border="1">
<tr><th>ID</th><th>Email</th><th>Status</th><th>FTD</th></tr>

<?php

if ($date_from && $date_to) {

    $data = [
        'date_from' => $date_from . " 00:00:00",
        'date_to'   => $date_to . " 23:59:59",
        'page'      => 0,
        'limit'     => 100
    ];

    $ch = curl_init('https://crm.belmar.pro/api/v1/getstatuses');

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'token: ba67df6a-a17c-476f-8e95-bcdb75ed3958',
        'Content-Type: application/json'
    ]);

    $response = curl_exec($ch);

    if (curl_error($ch)) {
        echo "<tr><td colspan='4'>cURL ошибка: " . curl_error($ch) . "</td></tr>";
    }

    curl_close($ch);

    $json = json_decode($response, true);

    if (!empty($json['status']) && !empty($json['data'])) {

        foreach ($json['data'] as $lead) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($lead['id'] ?? '-') . "</td>";
            echo "<td>" . htmlspecialchars($lead['email'] ?? '-') . "</td>";
            echo "<td>" . htmlspecialchars($lead['status'] ?? '-') . "</td>";
            echo "<td>" . htmlspecialchars($lead['ftd'] ?? '-') . "</td>";
            echo "</tr>";
        }

    } else {

        $error = $json['error'] ?? 'Нет данных';
        echo "<tr><td colspan='4'>".$error."</td></tr>";
    }
}
?>

</table>

<br>
<a href="index.php">← Назад к форме</a>
</div>
</body>
</html>