<?php

require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $published_at = $_POST['published_at'] ?? '';

    if ($id <= 0 || $title === '' ||
        $content === '' || $author === '' ||
        $published_at === '') {

        exit('Invalid article data.');
    }

    updateArticle(
        $id,
        $title,
        $content,
        $author,
        $published_at
    );

    header('Location: index.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);

$article = getArticleById($id);

if (!$article) {
    exit('Article not found.');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit article</title>
</head>
<body>

<h1>Edit article</h1>

<form method="POST" action="edit.php">

    <input type="hidden" name="id"
           value="<?= $article['id'] ?>">

    <label>Title:</label><br>

    <input type="text" name="title"
           value="<?= htmlspecialchars($article['title']) ?>"
           maxlength="255" required>

    <br><br>

    <label>Content:</label><br>

    <textarea name="content" required><?= htmlspecialchars($article['content']) ?></textarea>

    <br><br>

    <label>Author:</label><br>

    <input type="text" name="author"
           value="<?= htmlspecialchars($article['author']) ?>"
           maxlength="100" required>

    <br><br>

    <label>Published at:</label><br>

    <input type="date" name="published_at"
           value="<?= htmlspecialchars($article['published_at']) ?>"
           required>

    <br><br>

    <button type="submit">Save changes</button>

</form>

<br>

<a href="index.php">Cancel</a>

</body>
</html>