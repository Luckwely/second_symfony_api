<?php

namespace App\Controller\Api\Category;

use App\Services\CategoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class RemoveCategoryController extends AbstractController
{
    #[Route('/api/categories/{id}', name: 'category.delete', methods:['DELETE'])]
    public function __invoke(int $id, CategoryService $categoryService): JsonResponse
    {
        $categoryService->remove($id);

        return $this->json([
            'message' => 'Remove',
            'id' => $id
        ]);
    }
}
