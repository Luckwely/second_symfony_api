<?php

namespace App\Services;

use App\DTO\Category\CreateCategoryDTO;
use App\Entity\Category;
use App\Repository\CategoryRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Flex\Response;

final class CategoryService
{
    public function __construct(private CategoryRepository $categoryRepository) {}

    public function findLatest(?string $search = null , ?string $sort = 'DESC'): array
    {
        $data = [];

        foreach ($this->categoryRepository->findWithFilters($search, $sort) as $category) {
            $data[] = [
                'id' => $category->getId(),
                'title' => $category->getTitle(),
                'description' => $category->getDescription(),
                'createdAt' => $category->getCreatedAt()->format('Y-d-m h:i:s'),
                'nb_post' => $category->getArticles()->count()
            ];
        }

        return $data;
    }

    public function findById(int $id)
    {
        $category = $this->categoryRepository->find($id);

        if (!$category) {
            throw new NotFoundHttpException(
                "Category not found"
            );
        }

        $articles = [];

        foreach ($category->getArticles() as $article) {
           $articles[] = [
                'id' => $article->getId(),
                'title' => $article->getTitle(),
                'description' => $article->getDescription()
           ];
        }

        return $data[] = [
            'id' => $category->getId(),
            'title' => $category->getTitle(),
            'description' => $category->getDescription(),
            'createdAt' => $category->getCreatedAt()->format('Y-d-m h:i:s'),
            'articles' => $articles
        ];
    }

    public function save(CreateCategoryDTO $dto): Category
    {
        $category = new Category();
        $category->setTitle($dto->title);
        $category->setDescription($dto->description);

        return $this->categoryRepository->save($category);
    }

    public function remove(int $id)
    {
        $this->categoryRepository->remove($id);
    }
}
