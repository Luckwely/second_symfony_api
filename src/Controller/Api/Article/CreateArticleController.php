<?php

namespace App\Controller\Api\Article;

use App\DTO\Article\CreateArticleDTO;
use App\Services\ArticleService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

final class CreateArticleController extends AbstractController
{
    #[Route('/api/articles', name: 'article.create', methods:['POST'])]
    public function __invoke(#[MapRequestPayload()] CreateArticleDTO $dto, ArticleService $service): JsonResponse
    {
        $article = $service->save($dto);
        return $this->json([
            'message' => 'create article',
            'article' => $article
        ]);
    }
}
