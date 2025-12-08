<?php

namespace App\Repository;

use App\Entity\Wizard;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Wizard>
 */
class WizardRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Wizard::class);
    }

    /**
     * @param int $start
     * @param int $length
     * @return array
     */
    public function findAllForList(int $start = 0, int $length = 15): array
    {
        $qb = $this->createQueryBuilder('w');

        $countQb = clone $qb;

        $maxCount = (int)$countQb
            ->select('COUNT(DISTINCT w.id)')
            ->getQuery()
            ->getSingleScalarResult();

        $objects = $qb
            ->select('w')
            ->orderBy('w.id', 'DESC')
            ->setFirstResult($start)
            ->setMaxResults($length)
            ->getQuery()
            ->getResult();

        return [
            'maxCount' => $maxCount,
            'objects' => $objects,
        ];
    }
}
