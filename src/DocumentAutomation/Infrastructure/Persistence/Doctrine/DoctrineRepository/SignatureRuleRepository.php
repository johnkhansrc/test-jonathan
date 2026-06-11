<?php

namespace App\DocumentAutomation\Infrastructure\Persistence\Doctrine\DoctrineRepository;

use App\DocumentAutomation\Infrastructure\Persistence\Schemat\SignatureRule;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SignatureRule>
 */
class SignatureRuleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SignatureRule::class);
    }
}
