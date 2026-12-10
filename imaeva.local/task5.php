<?php
$news = [
    ["title" => "Открылась новая библиотека", "views" => 120],
    ["title" => "Итоги олимпиады по программированию", "views" => 340],
    ["title" => "Расписание сессии обновлено", "views" => 980],
    ["title" => "Встреча выпускников факультета", "views" => 75],
    ["title" => "Стартовал набор в спортивные секции", "views" => 210],
];
$totalViews = 0;

foreach ($news as $item) {
    $totalViews += $item["views"];
}

$averageViews = $totalViews / count($news);

echo "Всего просмотров: " . $totalViews . "\n<br>";
echo "В среднем на новость: " . round($averageViews, 1) . "\n";
?>