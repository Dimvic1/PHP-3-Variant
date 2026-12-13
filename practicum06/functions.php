<?php

// Отримання всіх статей або пошук за заголовком
function listArticles(PDO $pdo, string $query = ''): array
{
    if ($query !== '') {
        $sql = "SELECT * FROM articles
                WHERE title LIKE :query
                ORDER BY id DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'query' => '%' . $query . '%'
        ]);
    } else {
        $sql = "SELECT * FROM articles ORDER BY id DESC";
        $stmt = $pdo->query($sql);
    }

    return $stmt->fetchAll();
}

// Отримання однієї статті за її ідентифікатором
function getArticle(PDO $pdo, int $id): ?array
{
    $sql = "SELECT * FROM articles WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    $article = $stmt->fetch();

    return $article ?: null;
}

// Створення нової статті
function createArticle(PDO $pdo, array $data): int
{
    $sql = "INSERT INTO articles (title, content, author, published_at)
            VALUES (:title, :content, :author, NULL)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'title' => $data['title'],
        'content' => $data['content'],
        'author' => $data['author']
    ]);

    return (int) $pdo->lastInsertId();
}

// Публікація статті
function publishArticle(PDO $pdo, int $id): bool
{
    $sql = "UPDATE articles
            SET published_at = NOW()
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    return $stmt->rowCount() > 0;
}