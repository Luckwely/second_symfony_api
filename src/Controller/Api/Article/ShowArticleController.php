<?php

namespace App\Controller\Api\Article;

use App\Services\ArticleService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class ShowArticleController extends AbstractController
{
    #[Route('/api/articles/{id}', name: 'article.show', methods:['GET'], format:'json')]
    public function index(int $id, ArticleService $service): JsonResponse
    {
        return $this->json([
            'message' => 'List Article',
            'article' => $service->findOne($id)
        ]);
    }
}
