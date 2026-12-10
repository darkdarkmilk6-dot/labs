<?php
$news = [
    ["title" => "Открылась новая библиотека", "views" => 120],
    ["title" => "Итоги олимпиады по программированию", "views" => 340],
    ["title" => "Расписание сессии обновлено", "views" => 980],
    ["title" => "Встреча выпускников факультета", "views" => 75],
    ["title" => "Стартовал набор в спортивные секции", "views" => 210],
];
  $totalViews = 0;
foreach ($news as $item)
    if ($item["views"] > 200) {
        echo $item["title"] . " — популярная новость!\n<br>";
        $totalViews++;
    }

echo "Всего просмотров: " . $totalViews . "\n<br>";
?>
