<?php

namespace Roderik\MagentoBundle\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Roderik\MagentoBundle\Entity\IncomingSync;

class IncomingSyncRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, IncomingSync::class);
    }

    public function findUnprocessed(): array
    {
        return $this->createQueryBuilder('s')
            ->where('s.processed = false')
            ->orderBy('s.receivedAt', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
