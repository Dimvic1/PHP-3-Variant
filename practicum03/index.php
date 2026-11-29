<?php
require_once __DIR__ .'/classes/Parent.php';
require_once __DIR__ .'/classes/Child.php';
require_once __DIR__ .'/classes/Class_manager.php';
require_once __DIR__ .'/lib/functions.php';

// Створення менеджера
$blog = new Blog();

// Створення об'єктів базового класу
$article1 = new Article(
    "HTML",
    "HTML - стандартизована мова розмітки документів для перегляду вебсторінок у браузері.",
    "Andrew",
    "2026-11-24"
);

$article2 = new Article(
    "C++",
    "C++ - мова програмування загального призначення[1] з підтримкою кількох парадигм програмування: об'єктно-орієнтованої, узагальненої, процедурної та ін. Б'ярн Страуструп (англ. Bjarne Stroustrup) почав створювати C++ в AT&T Bell Laboratories (Мюррей-Хілл[en], Нью-Джерсі) у 1979 році.",
    "Mari",
    "2026-11-25"
);

// Створення об'єктів похідного класу
$article3 = new FeaturedArticle(
    "Java",
    "Java — об'єктно-орієнтована мова програмування, випущена 1995 року компанією «Sun Microsystems» як основний компонент платформи Java.",
    "Oleg",
    "2026-11-26",
    "images/first.jpg",
    1
);

$article4 = new FeaturedArticle(
    "JavaScript",
    "JavaScript (JS) — динамічна, об'єктно-орієнтована прототипна мова програмування. Реалізація стандарту ECMAScript.",
    "Dmytro",
    "2026-11-27",
    "images/second.jpg",
    1
);

// Додавання об'єктів до менеджера
$blog->addArticle($article1);
$blog->addArticle($article2);
$blog->addArticle($article3);
$blog->addArticle($article4);

?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Blog</title>
</head>
<body>

<h1>Список статей</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>Тип статті</th>
        <th>Назва</th>
        <th>Автор</th>
        <th>Дата публікації</th>
        <th>Скорочений зміст</th>
        <th>Slug</th>
        <th>Банер</th>
        <th>Повна інформація</th>
    </tr>

    <?php foreach ($blog->listRecent() as $article): ?>
        <tr>
            <td><?= get_class($article) ?></td>

            <td><?= htmlspecialchars($article->getTitle()) ?></td>

            <td><?= htmlspecialchars($article->getAuthor()) ?></td>

            <td><?= htmlspecialchars($article->getPublishedAt()) ?></td>

            <td>
                <?= htmlspecialchars(
                    truncateText($article->getContent(), 40)
                ) ?>
            </td>

            <td>
                <?= htmlspecialchars(
                    makeSlug($article->getTitle())
                ) ?>
            </td>

            <td>
                <?php if ($article instanceof FeaturedArticle): ?>
                    <img
                        src="<?= htmlspecialchars($article->getBannerImage()) ?>"
                        alt="Банер статті"
                        width="150"
                        >
                    <?php else: ?>
                         —
                    <?php endif; ?>
            </td>
            <td>
                <?= nl2br(htmlspecialchars($article->getInfo())) ?>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<h2>Статті автора Dmytro</h2>

<ul>
    <?php foreach ($blog->findByAuthor("Dmytro") as $article): ?>
        <li><?= htmlspecialchars($article->getTitle()) ?></li>
    <?php endforeach; ?>
</ul>

</body>
</html>