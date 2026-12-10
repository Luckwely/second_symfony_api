<?php

namespace App\Services;

use App\DTO\Article\CreateArticleDTO;
use App\Repository\ArticleRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class ArticleService
{
    public function __construct(private ArticleRepository $articleRepo) {}

    public function findLatestWithFilter(?string $search = null, ?string $sort = 'DESC'): array
    {
        $articles = $this->articleRepo->findLatestWithFilter($search, $sort);

        $data = [];

        foreach ($articles as $a) {
            $data[] = [
                "id" => $a->getId(),
                "title" => $a->getTitle(),
                "description" => $a->getDescription(),
                "createdAt" => $a->getCreatedAt(),
                "category" => [
                    "id" => $a->getCategory()->getId(),
                    "title" => $a->getCategory()->getTitle(),
                    "createdAt" => $a->getCategory()->getCreatedAt()->format('Y-m-d h:i:s'),
                ]
            ];
        }

        return $data;
    }

    public function findOne(int $id)
    {
        $article = $this->articleRepo->find($id);

        if (!$article) {
            throw new NotFoundHttpException("Article not found");
        }

        return [
            "id" => $article->getId(),
            "title" => $article->getTitle(),
            "description" => $article->getDescription(),
            "createdAt" => $article->getCreatedAt(),
            "category" => [
                "id" => $article->getCategory()->getId(),
                "title" => $article->getCategory()->getTitle(),
                "createdAt" => $article->getCategory()->getCreatedAt()->format("Y-m-d h:i:s")
            ]
        ];
    }
}
