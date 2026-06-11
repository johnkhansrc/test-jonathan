<?php

namespace App\DocumentAutomation\Infrastructure\Persistence\Doctrine\DoctrineRepository;

use App\DocumentAutomation\Infrastructure\Persistence\Schemat\StaplingConfig;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<StaplingConfig>
 */
class StaplingConfigRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, StaplingConfig::class);
    }
}
