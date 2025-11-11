<?php

namespace App\Repository;

use App\Entity\Recipe;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Recipe>
 */
class RecipeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Recipe::class);
    }

    public function findByAuthor(User $user): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.author = :user')
            ->setParameter('user', $user)
            ->orderBy('r.titleRecipe', 'ASC')
            ->getQuery()
            ->getResult()
        ;
    }

    public function findLastPublic(int $limit): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.public = :public')
            ->setParameter('public', true)
            ->orderBy('r.createAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult()
        ;
    }

	public function searchPublic(string $searchTerm, int $limit = 20): array
    {
		$qb = $this->createQueryBuilder('r')
			->andWhere('r.public = :public')
			->setParameter('public', true)
			->orderBy('r.createAt', 'DESC')
		;

		$normalized = trim($searchTerm);
		if ($normalized !== '') {
			$qb
				->andWhere('(r.titleRecipe LIKE :term OR r.description LIKE :term)')
				->setParameter('term', '%' . $normalized . '%')
			;
		}

		return $qb
			->setMaxResults($limit)
			->getQuery()
			->getResult()
		;
	}

    //    /**
    //     * @return Recipe[] Returns an array of Recipe objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('r.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Recipe
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
