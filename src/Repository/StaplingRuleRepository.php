<?php

namespace App\Repository;

use App\Entity\StaplingRule;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method StaplingRule|null find($id, $lockMode = null, $lockVersion = null)
 * @method StaplingRule|null findOneBy(array $criteria, array $orderBy = null)
 * @method StaplingRule[]    findAll()
 * @method StaplingRule[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 * @extends ServiceEntityRepository<StaplingRule>
 */
class StaplingRuleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, StaplingRule::class);
    }
}
