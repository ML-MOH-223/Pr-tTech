<?php

namespace App\Repository;

use App\Entity\Categorie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CategorieRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Categorie::class);
    }

    public function compterMateriels(): array
    {
        return $this->createQueryBuilder('c')
            ->select('c.libelle AS libelle, COUNT(m.id) AS total')
            ->leftJoin('c.materiels', 'm')
            ->groupBy('c.id')
            ->orderBy('c.libelle', 'ASC')
            ->getQuery()
            ->getResult();
    }
}