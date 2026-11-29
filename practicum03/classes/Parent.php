<?php

class Article
{
    private string $title;
    protected string $content;
    private string $author;
    private string $publishedAt;

    public function __construct(
        string $title,
        string $content,
        string $author,
        string $publishedAt
    ) {
        $this->title = $title;
        $this->content = $content;
        $this->author = $author;
        $this->publishedAt = $publishedAt;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }
    public function getTitle(): string
    {
    return $this->title;
    }

    public function getContent(): string
    {
    return $this->content;
}
    public function getPublishedAt(): string
    {
        return $this->publishedAt;
    }

    public function getInfo(): string
    {
        return "Назва: " . $this->title . "\n"
             . "Зміст: " . $this->content . "\n"
             . "Автор: " . $this->author . "\n"
             . "Дата публікації: " . $this->publishedAt;
    }
}