<?php

require_once 'db.php';

header('Content-Type: application/json; charset=utf-8');


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'error' => 'Метод запиту не підтримується.'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    http_response_code(400);

    echo json_encode([
        'error' => 'Некоректний формат даних.'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}


$title = trim($data['title'] ?? '');
$content = trim($data['content'] ?? '');
$author = trim($data['author'] ?? '');

if ($title === '' || $content === '' || $author === '') {
    http_response_code(400);

    echo json_encode([
        'error' => 'Заповніть усі поля.'
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

try {
    $stmt = $pdo->prepare(
        'INSERT INTO articles (title, content, author, published_at)
         VALUES (:title, :content, :author, NOW())'
    );

    $stmt->execute([
        ':title' => $title,
        ':content' => $content,
        ':author' => $author
    ]);

    http_response_code(201);

    echo json_encode([
        'success' => true,
        'message' => 'Статтю успішно додано.',
        'id' => $pdo->lastInsertId()
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        'error' => 'Не вдалося додати статтю.'
    ], JSON_UNESCAPED_UNICODE);
}