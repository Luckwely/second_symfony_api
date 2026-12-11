<?php

namespace App\Services;

use App\DTO\Article\CreateArticleDTO;
use App\Entity\Article;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class ArticleService
{
    public function __construct(
        private ArticleRepository $articleRepo,
        private CategoryRepository $categoryRepo
    ) {}

    public function findLatestWithFilter(?string $search = null, ?string $sort = 'DESC'): array
    {
        $articles = $this->articleRepo->findLatestWithFilter($search, $sort);

        if (!$articles) {
            throw new NotFoundHttpException("Article not found");
        }

        $data = [];

        foreach ($articles as $a) {

            $category = null;

            if ($a->getCategory()) {
                $category = [
                    "id" => $a->getCategory()->getId(),
                    "title" => $a->getCategory()->getTitle(),
                    "createdAt" => $a->getCategory()->getCreatedAt()->format('Y-m-d h:i:s'),
                ];
            }
            $data[] = [
                "id" => $a->getId(),
                "title" => $a->getTitle(),
                "description" => $a->getDescription(),
                "createdAt" => $a->getCreatedAt(),
                "category" => $category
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

        $category = null;

        if ($article->getCategory()) {
            $category = [
                "id" => $article->getCategory()->getId(),
                "title" => $article->getCategory()->getTitle(),
                "createdAt" => $article->getCategory()->getCreatedAt()->format("Y-m-d h:i:s")
            ];
        }

        return [
            "id" => $article->getId(),
            "title" => $article->getTitle(),
            "description" => $article->getDescription(),
            "createdAt" => $article->getCreatedAt(),
            "category" => $category
        ];
    }

    public function save(CreateArticleDTO $dto): array 
    {
        $category = $this->categoryRepo->find($dto->categoryId);

        if (!$category) {
            throw new NotFoundHttpException("Category not found");
        }

        $article = $this->articleRepo->save($dto, $category);
        if ($article->getCategory()) {
            $category = [
                'id' => $article->getCategory()->getId(),
                'title' => $article->getCategory()->getTitle(),
                'createdAt' => $article->getCategory()->getCreatedAt()->format('Y-m-m h:i:s'),
            ];
        }

        return [
            "id" => $article->getId(),
            "title" => $article->getTitle(),
            "description" => $article->getDescription(),
            "createdAt" => $article->getCreatedAt(),
            "category" => $category
        ];
    }
}
