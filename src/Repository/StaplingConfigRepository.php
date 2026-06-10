<?php

namespace App\Repository;

use App\Entity\StaplingConfig;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method StaplingConfig|null find($id, $lockMode = null, $lockVersion = null)
 * @method StaplingConfig|null findOneBy(array $criteria, array $orderBy = null)
 * @method StaplingConfig[]    findAll()
 * @method StaplingConfig[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 * @extends ServiceEntityRepository<StaplingConfig>
 */
class StaplingConfigRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, StaplingConfig::class);
    }
}
