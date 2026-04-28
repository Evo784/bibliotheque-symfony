<?php

namespace App\Repository;

use App\Entity\Livre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Livre>
 */
class LivreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Livre::class);
    }

    public function rechercher(?string $motCle, ?int $categorieId, bool $dispoUniquement = false): array
    {
        $qb = $this->createQueryBuilder('l')
            ->leftJoin('l.categorie', 'c')->addSelect('c')
            ->orderBy('l.titre', 'ASC');

        if ($motCle) {
            $qb->andWhere('l.titre LIKE :mc OR l.auteur LIKE :mc')
               ->setParameter('mc', '%' . $motCle . '%');
        }
        if ($categorieId) {
            $qb->andWhere('c.id = :cid')->setParameter('cid', $categorieId);
        }
        if ($dispoUniquement) {
            $qb->andWhere('l.disponible = true');
        }

        return $qb->getQuery()->getResult();
    }
}
