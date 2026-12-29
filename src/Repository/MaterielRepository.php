<?php

namespace App\Repository;

use App\Entity\Materiel;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class MaterielRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Materiel::class);
    }

    public function findByFiltres(int $categorie, string $etat, string $motCle): array
    {
        $qb = $this->createQueryBuilder('m')->orderBy('m.reference', 'ASC');

        if ($categorie > 0) {
            $qb->andWhere('m.categorie = :categorie')->setParameter('categorie', $categorie);
        }
        if ($etat !== '') {
            $qb->andWhere('m.etat = :etat')->setParameter('etat', $etat);
        }
        if ($motCle !== '') {
            $qb->andWhere('(m.nom LIKE :mot OR m.reference LIKE :mot OR m.description LIKE :mot)')
                ->setParameter('mot', '%'.$motCle.'%');
        }

        return $qb->getQuery()->getResult();
    }
}