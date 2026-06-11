<?php

namespace App\DocumentAutomation\Infrastructure\Persistence\Doctrine\DoctrineRepository;

use App\DocumentAutomation\Infrastructure\Persistence\Schemat\SignatureConfig;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SignatureConfig>
 */
class SignatureConfigRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SignatureConfig::class);
    }
}
