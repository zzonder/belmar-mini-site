<?php
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $firstName = trim($_POST['firstName']);
    $lastName  = trim($_POST['lastName']);
    $phone     = trim($_POST['phone']);
    $email     = trim($_POST['email']);

    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'];
    $landingUrl = (isset($_SERVER['HTTPS']) ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'];

    $data = [
        "firstName"   => $firstName,
        "lastName"    => $lastName,
        "phone"       => $phone,
        "email"       => $email,
        "countryCode" => "GB",
        "box_id"      => 28,
        "offer_id"    => 5,
        "landingUrl"  => $landingUrl,
        "ip"          => $ip,
        "password"    => "qwerty12",
        "language"    => "en"
    ];

    $ch = curl_init('https://crm.belmar.pro/api/v1/addlead');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'token: ba67df6a-a17c-476f-8e95-bcdb75ed3958',
        'Content-Type: application/json'
    ]);

    $response = curl_exec($ch);

    if (curl_error($ch)) {
        $error = "cURL ошибка: " . curl_error($ch);
    }

    curl_close($ch);

    $json = json_decode($response, true);

    if (!empty($json['status']) && $json['status'] == true) {
        $today = date('Y-m-d');
        header("Location: table.php?date_from=$today&date_to=$today");
        exit;
    } else {
        $error = "Ошибка при отправке данных!";
        if (!empty($json['error'])) {
            $error .= " Ответ сервера: " . htmlspecialchars($json['error']);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Добавление лида</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Добавление лида</h1>

        <?php if (!empty($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <form method="post">
            <input type="text" name="firstName" placeholder="Имя" required>
            <input type="text" name="lastName" placeholder="Фамилия" required>
            <input type="text" name="phone" placeholder="+447123456789" required>
            <input type="email" name="email" placeholder="Email" required>
            <button type="submit">Отправить</button>
        </form>

         <p><a href="table.php">Посмотреть статусы лидов</a></p>
</div>
</body>
</html>