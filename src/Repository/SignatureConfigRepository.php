<?php

namespace App\Repository;

use App\Entity\SignatureConfig;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method SignatureConfig|null find($id, $lockMode = null, $lockVersion = null)
 * @method SignatureConfig|null findOneBy(array $criteria, array $orderBy = null)
 * @method SignatureConfig[]    findAll()
 * @method SignatureConfig[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 * @extends ServiceEntityRepository<SignatureConfig>
 */
class SignatureConfigRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SignatureConfig::class);
    }
}
