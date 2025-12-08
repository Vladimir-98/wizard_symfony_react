<?php

namespace App\Repository;

use App\Entity\EntityFieldSetting;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EntityFieldSetting>
 */
class EntityFieldSettingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EntityFieldSetting::class);
    }

    /**
     * @return array
     */
    public function findAllGroupCategories(): array
    {
        $all = $this
            ->createQueryBuilder('efs')
            ->getQuery()
            ->getResult();

        $groups = [];
        foreach ($all as $item) {
            $groups[$item->getCategory()][] = [
                'id' => $item->getId(),
                'type' => $item->getType(),
                'value' => $item->getValue(),
                'label' => $item->getLabel(),
            ];
        }

        return $groups;
    }

    /**
     * @return array
     */
    public function findAllCategories(): array
    {
        $all = $this
            ->createQueryBuilder('efs')
            ->getQuery()
            ->getResult();

        $groups = [];
        foreach ($all as $item) {
            $groups[$item->getId()] = [
                'id' => $item->getId(),
                'type' => $item->getType(),
                'value' => $item->getValue(),
                'label' => $item->getLabel(),
            ];
        }

        return $groups;
    }
}
