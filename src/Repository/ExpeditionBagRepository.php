<?php

namespace App\Repository;

use App\Entity\ExpeditionBag;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ExpeditionBag>
 *
 * @method ExpeditionBag|null find($id, $lockMode = null, $lockVersion = null)
 * @method ExpeditionBag|null findOneBy(array $criteria, array $orderBy = null)
 * @method ExpeditionBag[]    findAll()
 * @method ExpeditionBag[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ExpeditionBagRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ExpeditionBag::class);
    }

    public function findLastLotCode(): ?string
    {
        $expeditionBag = $this->findOneBy([], ['id' => 'DESC']);
        return $expeditionBag ? $expeditionBag->getExpeditionCode() : null;
    }

    public function findAllByAccount(int $accountId): array
    {
        return $this->createQueryBuilder('e')
            ->innerJoin('e.account', 'a')
            ->where('a.id = :accountId')
            ->setParameter('accountId', $accountId)
            ->orderBy('e.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

//    /**
//     * @return ExpeditionBag[] Returns an array of ExpeditionBag objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('e.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?ExpeditionBag
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
