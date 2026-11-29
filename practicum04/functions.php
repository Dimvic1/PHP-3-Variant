<?php

require_once 'db.php';

function getArticles()
{
    global $pdo;

    $stmt = $pdo->query('SELECT * FROM articles');

    return $stmt->fetchAll();
}

function getArticleById($id)
{
    global $pdo;

    $stmt = $pdo->prepare(
        'SELECT * FROM articles WHERE id = :id'
    );

    $stmt->execute([
        ':id' => $id
    ]);

    return $stmt->fetch();
}

function findByAuthor($author)
{
    global $pdo;

    $stmt = $pdo->prepare(
        'SELECT * FROM articles WHERE author = :author'
    );

    $stmt->execute([
        ':author' => $author
    ]);

    return $stmt->fetchAll();
}

function listRecent($limit)
{
    global $pdo;

    $stmt = $pdo->prepare(
        'SELECT * FROM articles
         ORDER BY published_at DESC
         LIMIT :limit'
    );

    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll();
}

function addArticle($title, $content, $author, $published_at)
{
    global $pdo;

    $stmt = $pdo->prepare(
        'INSERT INTO articles
        (title, content, author, published_at)
        VALUES (:title, :content, :author, :published_at)'
    );

    return $stmt->execute([
        ':title' => $title,
        ':content' => $content,
        ':author' => $author,
        ':published_at' => $published_at
    ]);
}

function updateArticle($id, $title, $content, $author, $published_at)
{
    global $pdo;

    $stmt = $pdo->prepare(
        'UPDATE articles SET
        title = :title,
        content = :content,
        author = :author,
        published_at = :published_at
        WHERE id = :id'
    );

    return $stmt->execute([
        ':id' => $id,
        ':title' => $title,
        ':content' => $content,
        ':author' => $author,
        ':published_at' => $published_at
    ]);
}

function deleteArticle($id)
{
    global $pdo;

    $stmt = $pdo->prepare(
        'DELETE FROM articles WHERE id = :id'
    );

    return $stmt->execute([
        ':id' => $id
    ]);
}