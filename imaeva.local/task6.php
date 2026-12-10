<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лента новостей</title>
</head>
<body>
    <h1>Лента новостей</h1>
    <ul>
    <?php
$news = [
    ["title" => "Открылась новая библиотека", "views" => 120],
    ["title" => "Итоги олимпиады по программированию", "views" => 340],
    ["title" => "Расписание сессии обновлено", "views" => 980],
    ["title" => "Встреча выпускников факультета", "views" => 75],
    ["title" => "Стартовал набор в спортивные секции", "views" => 210],
];
foreach ($news as $item): ?>
<li><strong><?= htmlspecialchars($item["title"]) ?></strong> — <?= $item["views"] ?> просмотров</li>
    <?php endforeach; ?>
    </ul>
</body>
</html>