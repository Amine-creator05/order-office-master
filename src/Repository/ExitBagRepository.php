<?php

namespace App\Repository;

use App\Entity\ExitBag;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ExitBag>
 *
 * @method ExitBag|null find($id, $lockMode = null, $lockVersion = null)
 * @method ExitBag|null findOneBy(array $criteria, array $orderBy = null)
 * @method ExitBag[]    findAll()
 * @method ExitBag[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ExitBagRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ExitBag::class);
    }

    public function findLastLotCode(): ?string
    {
        $exitBag = $this->findOneBy([], ['id' => 'DESC']);
        return $exitBag ? $exitBag->getLotCode() : null;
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

   public function findByCodeAndNotAlreadyExpediated(string $lotCode): ?ExitBag
   {
       return $this->createQueryBuilder('a')
            ->leftJoin('a.expeditionBag', 'eb')
            ->where('a.lotCode = :lotCode')
            ->andWhere('eb IS NULL')
            ->setParameter('lotCode', $lotCode)
            ->getQuery()
            ->getOneOrNullResult()
       ;
   }


   public function findExitBagByCode(string $code): ?ExitBag
   {
       return $this->createQueryBuilder('e')
           ->where('e.lotCode = :code')
           ->setParameter('code', $code)
           ->getQuery()
           ->getOneOrNullResult();
   }

    /**
        * @return ExitBag[] Returns an array of Parcel objects
    */
    public function findExitBagByExpeditionBag($expeditionBag): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.expeditionBag = :val')
            ->setParameter('val', $expeditionBag)
            ->orderBy('e.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function nbrExitBagsToExpediate(): int
    {
        return $this->createQueryBuilder('e')
            ->select('COUNT(e.id)')
            ->leftJoin('e.expeditionBag', 'eb')
            ->andWhere('eb IS NULL')
            ->getQuery()
            ->getSingleScalarResult();
    }
//    /**
//     * @return ExitBag[] Returns an array of ExitBag objects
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

//    public function findOneBySomeField($value): ?ExitBag
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
