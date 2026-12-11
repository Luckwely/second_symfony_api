<?php

namespace App\Repository;

use App\DTO\Article\CreateArticleDTO;
use App\Entity\Article;
use App\Entity\Category;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Article>
 */
class ArticleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Article::class);
    }

    public function findLatestWithFilter(?string $search = null, ?string $sort = "DESC"): array
    {
        $qb = $this->createQueryBuilder("a");

        if ($search !== null && $search !== '') {
            $qb->andWhere('a.title Like :search OR a.description LIKE :search')
                ->setParameter('search', '%'. $search .'%');
        }

        if ($sort !== null && $sort !== '') {
            $qb->orderBy('a.createdAt', $sort);
        }

        return $qb->getQuery()->getResult();
    }

    public function save(CreateArticleDTO $dto, Category $category): Article
    {
        $article = new Article();
        $article->setTitle($dto->title);
        $article->setDescription($dto->description);
        $article->setCategory($category);

        $this->getEntityManager()->persist($article);
        $this->getEntityManager()->flush();

        return $article;
    }

//    /**
//     * @return Article[] Returns an array of Article objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Article
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
