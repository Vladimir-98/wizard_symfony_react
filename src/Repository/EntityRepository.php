<?php

namespace App\Repository;

use App\Entity\Entity;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Entity>
 */
class EntityRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Entity::class);
    }

    /**
     * @return array
     */
    public function findAllForWizard(): array
    {
        return $this
            ->createQueryBuilder('e')
            ->where('e.isWizard = 1')
            ->orderBy('e.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @param array $namespaces
     * @return array
     */
    public function findAllByNamespaces(array $namespaces): array
    {
        $entities = $this
            ->createQueryBuilder('e')
            ->where('e.namespace IN (:namespaces)')
            ->setParameter('namespaces', $namespaces)
            ->getQuery()
            ->getResult();

        $data = [];
        foreach ($entities as $entity) {
            if (!isset($data[$entity->getNamespace()])) {
                $data[$entity->getNamespace()] = $entity;
            }
        }

        return $data;
    }
}
