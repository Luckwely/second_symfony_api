<?php

namespace App\Controller\Api\Category;

use App\Services\CategoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class ListCategoryController extends AbstractController
{
    #[Route('/api/categories', name: 'categories.index', methods:['GET'])]
    public function __invoke(Request $request, CategoryService $categoryService): JsonResponse
    {
        $search = (string) $request->query->get('search');
        $sort = (string) $request->query->get('sort');

        $categories = $categoryService->findLatest($search, $sort);

        return $this->json([
            'message' => 'Liste des categories',
            'categories' => $categories
        ]);
    }
}
