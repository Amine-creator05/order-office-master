<?php

namespace App\Repository;

use App\Entity\DepositorType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<DepositorType>
 *
 * @method DepositorType|null find($id, $lockMode = null, $lockVersion = null)
 * @method DepositorType|null findOneBy(array $criteria, array $orderBy = null)
 * @method DepositorType[]    findAll()
 * @method DepositorType[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class DepositorTypeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DepositorType::class);
    }

//    /**
//     * @return DepositorType[] Returns an array of DepositorType objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('d')
//            ->andWhere('d.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('d.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?DepositorType
//    {
//        return $this->createQueryBuilder('d')
//            ->andWhere('d.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
