<?php

namespace App\Controller\Api\Article;

use App\Services\ArticleService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class ListArticleController extends AbstractController
{
    #[Route('/api/articles', name: 'article.index', methods:['GET'], format:'json')]
    public function __invoke(Request $request, ArticleService $service): JsonResponse
    {
        $search = (string) $request->query->get('search');
        $sort = (string) $request->query->get('sort');

        $articles = $service->findLatestWithFilter($search, $sort); 

        return $this->json([
            'message' => 'List Articles',
            'articles' => $articles
        ]);
    }
}
