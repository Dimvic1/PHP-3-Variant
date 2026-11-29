<?php

require_once __DIR__ .'/Parent.php';
require_once __DIR__ .'/Child.php';

class Blog
{
    private array $articles = [];

    public function addArticle(Article $article): void
    {
        $this->articles[] = $article;
    }

    public function findByAuthor(string $author): array
    {
        return array_filter(
            $this->articles,
            fn(Article $article) => 
                $article->getAuthor() === $author
        );
    }

    public function listRecent(): array
    {
        $articles = $this->articles;

        usort(
            $articles,
            fn(Article $a, Article $b) =>
                strcmp(
                    $b->getPublishedAt(),
                    $a->getPublishedAt()
                )
        );

        return $articles;
    }
}
?>