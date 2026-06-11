<?php

namespace App\DocumentAutomation\Infrastructure\Persistence\Doctrine\DoctrineRepository;

use App\DocumentAutomation\Infrastructure\Persistence\Schemat\StaplingRule;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<StaplingRule>
 */
class StaplingRuleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, StaplingRule::class);
    }
}
