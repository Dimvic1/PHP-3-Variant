<?php

require_once 'db.php';

header('Content-Type: application/json; charset=utf-8');

try {

    if (isset($_GET['q']) && $_GET['q'] !== '') {

        $search = '%' . $_GET['q'] . '%';

        $stmt = $pdo->prepare(
            'SELECT id, title, content, author, published_at
             FROM articles
             WHERE title LIKE :q
             ORDER BY published_at DESC'
        );

        $stmt->execute([
            ':q' => $search
        ]);

    } else {

        $stmt = $pdo->query(
            'SELECT id, title, content, author, published_at
             FROM articles
             ORDER BY published_at DESC'
        );

    }

    $articles = $stmt->fetchAll();

    echo json_encode(
        $articles,
        JSON_UNESCAPED_UNICODE
    );

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        'error' => 'Database error'
    ], JSON_UNESCAPED_UNICODE);

}