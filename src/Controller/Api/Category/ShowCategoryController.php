<?php

namespace App\Controller\Api\Category;

use App\Services\CategoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class ShowCategoryController extends AbstractController
{
    #[Route('/api/categories/{id}', name: 'category.show', methods:['GET'])]
    public function index(int $id, CategoryService $categoryService): JsonResponse
    {
        $category = $categoryService->findById($id);

        return $this->json([
            'message' => 'Category Details',
            'category' => $category
        ]);
    }
}
