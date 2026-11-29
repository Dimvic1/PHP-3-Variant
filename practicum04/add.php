<?php

require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $published_at = $_POST['published_at'] ?? '';

    if ($title === '' || $content === '' ||
        $author === '' || $published_at === '') {

        exit('Fill in all fields.');
    }

    addArticle($title, $content, $author, $published_at);

    header('Location: index.php');
    exit;
}