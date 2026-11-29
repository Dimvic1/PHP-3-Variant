<?php

function makeSlug(string $title): string
{
    $slug = mb_strtolower($title, 'UTF-8');
    $slug = preg_replace('/[^\p{L}\p{N}]+/u', '-', $slug);

    return trim($slug, '-');
}

function truncateText(string $text, int $length = 100): string
{
    if (mb_strlen($text, 'UTF-8') <= $length) {
        return $text;
    }

    return mb_substr($text, 0, $length, 'UTF-8') . '...';
}