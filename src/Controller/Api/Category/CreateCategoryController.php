<?php

namespace App\Controller\Api\Category;

use App\DTO\Category\CreateCategoryDTO;
use App\Services\CategoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final class CreateCategoryController extends AbstractController
{
    #[Route('/api/categories', name: 'categories.create', methods:['POST'])]
    public function __invoke(#[MapRequestPayload()] CreateCategoryDTO $dto, CategoryService $service): JsonResponse
    {
        $category = $service->save($dto);
        return $this->json([
            'message' => 'category creer avec suces',
            'categories' => $category
        ]);
    }
}
