<?php

require_once 'functions.php';

if (isset($_GET['author']) && $_GET['author'] !== '') {

    $articles = findByAuthor($_GET['author']);

} elseif (isset($_GET['limit'])) {

    $limit = max(1, min(100, (int)$_GET['limit']));
    $articles = listRecent($limit);

} else {

    $articles = getArticles();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Articles</title>
</head>
<body>

<h1>Articles</h1>

<h2>Find by author</h2>

<form method="GET" action="index.php">
    <input type="text" name="author"
           placeholder="Author" required>

    <button type="submit">Find</button>
</form>

<h2>Recent articles</h2>

<form method="GET" action="index.php">
    <input type="number" name="limit"
           placeholder="Number of articles"
           min="1" max="100" required>

    <button type="submit">Show recent</button>
</form>

<br>

<a href="index.php">Show all articles</a>

<h2>Article list</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Content</th>
        <th>Author</th>
        <th>Published at</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($articles as $article): ?>

        <tr>
            <td><?= $article['id'] ?></td>

            <td><?= htmlspecialchars($article['title']) ?></td>

            <td><?= htmlspecialchars($article['content']) ?></td>

            <td><?= htmlspecialchars($article['author']) ?></td>

            <td><?= htmlspecialchars($article['published_at']) ?></td>

            <td>
                <a href="edit.php?id=<?= $article['id'] ?>">
                    Edit
                </a>

                <form method="POST" action="delete.php"
                      onsubmit="return confirm('Delete this article?')">

                    <input type="hidden" name="id"
                           value="<?= $article['id'] ?>">

                    <button type="submit">Delete</button>

                </form>
            </td>
        </tr>

    <?php endforeach; ?>

</table>

<?php if (empty($articles)): ?>
    <p>No articles found.</p>
<?php endif; ?>

<h2>Add article</h2>

<form method="POST" action="add.php">

    <label>Title:</label><br>
    <input type="text" name="title"
           maxlength="255" required>

    <br><br>

    <label>Content:</label><br>
    <textarea name="content" required></textarea>

    <br><br>

    <label>Author:</label><br>
    <input type="text" name="author"
           maxlength="100" required>

    <br><br>

    <label>Published at:</label><br>
    <input type="date" name="published_at" required>

    <br><br>

    <button type="submit">Add article</button>

</form>

</body>
</html>