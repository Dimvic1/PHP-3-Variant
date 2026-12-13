<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

// Формування JSON-відповіді
function sendResponse(int $status, array $response): void
{
    http_response_code($status);

    echo json_encode(
        $response,
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );

    exit;
}

// Отримання параметрів запиту
$method = $_SERVER['REQUEST_METHOD'];
$resource = $_GET['resource'] ?? null;
$id = $_GET['id'] ?? null;
$action = $_GET['action'] ?? null;

// Перевірка HTTP-методу
if (!in_array($method, ['GET', 'POST'], true)) {
    sendResponse(405, [
        'success' => false,
        'error' => 'HTTP-метод не підтримується'
    ]);
}

// Перевірка ресурсу
if ($resource !== 'articles') {
    sendResponse(404, [
        'success' => false,
        'error' => 'Ресурс не знайдено'
    ]);
}

// Обробка GET-запитів
if ($method === 'GET') {

    if ($action !== null) {
        sendResponse(400, [
            'success' => false,
            'error' => 'GET не підтримує параметр action'
        ]);
    }

    // Отримання однієї статті
    if ($id !== null) {

        if (!ctype_digit((string) $id) || (int) $id < 1) {
            sendResponse(400, [
                'success' => false,
                'error' => 'Некоректний ідентифікатор статті'
            ]);
        }

        $article = getArticle($pdo, (int) $id);

        if ($article === null) {
            sendResponse(404, [
                'success' => false,
                'error' => 'Статтю не знайдено'
            ]);
        }

        sendResponse(200, [
            'success' => true,
            'data' => $article
        ]);
    }

    // Отримання списку статей
    $query = trim($_GET['q'] ?? '');
    $articles = listArticles($pdo, $query);

    sendResponse(200, [
        'success' => true,
        'data' => $articles
    ]);
}

// Обробка POST-запитів
if ($method === 'POST') {

    // Публікація статті
    if ($action === 'publish') {

        if (!is_string($id) || !ctype_digit($id) || (int) $id < 1) {
            sendResponse(400, [
                'success' => false,
                'error' => 'Необхідно вказати коректний id статті'
            ]);
        }

        $article = getArticle($pdo, (int) $id);

        if ($article === null) {
            sendResponse(404, [
                'success' => false,
                'error' => 'Статтю не знайдено'
            ]);
        }

        publishArticle($pdo, (int) $id);

        $updatedArticle = getArticle($pdo, (int) $id);

        sendResponse(200, [
            'success' => true,
            'data' => $updatedArticle
        ]);
    }

    // Створення статті
    if ($action === null) {

        // Перевірка зайвого параметра id
        if ($id !== null) {
            sendResponse(400, [
                'success' => false,
                'error' => 'Для створення статті параметр id не потрібен'
            ]);
        }

        $data = json_decode(file_get_contents('php://input'), true);

        if (!is_array($data)) {
            sendResponse(400, [
                'success' => false,
                'error' => 'Некоректний JSON'
            ]);
        }

        foreach (['title', 'content', 'author'] as $field) {
            if (!isset($data[$field]) ||
                !is_string($data[$field]) ||
                trim($data[$field]) === '') {

                sendResponse(400, [
                    'success' => false,
                    'error' => "Поле {$field} є обов'язковим"
                ]);
            }
        }

        $newId = createArticle($pdo, [
            'title' => trim($data['title']),
            'content' => trim($data['content']),
            'author' => trim($data['author'])
        ]);

        $newArticle = getArticle($pdo, $newId);

        sendResponse(201, [
            'success' => true,
            'data' => $newArticle
        ]);
    }

    // Обробка невідомої дії
    sendResponse(400, [
        'success' => false,
        'error' => 'Невідома дія'
    ]);
}