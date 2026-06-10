<?php

namespace App\Repository;

use App\Entity\SignatureRule;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method SignatureRule|null find($id, $lockMode = null, $lockVersion = null)
 * @method SignatureRule|null findOneBy(array $criteria, array $orderBy = null)
 * @method SignatureRule[]    findAll()
 * @method SignatureRule[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 * @extends ServiceEntityRepository<SignatureRule>
 */
class SignatureRuleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SignatureRule::class);
    }
}
