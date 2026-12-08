<?php

namespace App\Controller\Api\Category;

use App\Services\CategoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class ListCategoryController extends AbstractController
{
    #[Route('/api/categories', name: 'categories.index', methods:['GET'])]
    public function __invoke(CategoryService $categoryService): JsonResponse
    {
        $categories = $categoryService->findLatest();
        return $this->json([
            'message' => 'Liste des categories',
            'categories' => $categories
        ]);
    }
}
