<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результат обработки</title>
</head>
<body>
 <?php
  $username = htmlspecialchars($_POST["username"] ?? "");
    echo "Здравствуйте, $username!";
?>
</body>
</html>