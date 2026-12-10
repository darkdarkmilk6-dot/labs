<?php
declare(strict_types=1);

// Подключите ваш файл инициализации / авторизации (укажите свой путь)
require_once __DIR__ . '/auth.php';

// Проверяем авторизацию: если гость — функция сама сделает редирект или выдаст ошибку
$user = auth_require_user();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Помощь по аккаунту</title>
</head>
<body>
    <header>
        <h1>Центр поддержки</h1>
        <nav>
            <a href="account.php">Личный кабинет</a> |
            <a href="logout.php">Выйти</a>
        </nav>
    </header>

    <main>
        <p>Здравствуйте, <strong><?= htmlspecialchars($user['name'] ?? $user['email'] ?? 'Пользователь') ?></strong>!</p>
        <p>Эта страница доступна только авторизованным пользователям.</p>

        <h2>Частые вопросы</h2>
        <ul>
            <li><strong>Как сменить пароль?</strong> Перейдите в настройки профиля.</li>
            <li><strong>Как связаться с поддержкой?</strong> Напишите нам на support@example.com.</li>
        </ul>
    </main>
</body>
</html>с