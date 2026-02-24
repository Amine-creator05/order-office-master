<?php

namespace App\Repository;

use App\Entity\Parcel;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Parcel>
 *
 * @method Parcel|null find($id, $lockMode = null, $lockVersion = null)
 * @method Parcel|null findOneBy(array $criteria, array $orderBy = null)
 * @method Parcel[]    findAll()
 * @method Parcel[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ParcelRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Parcel::class);
    }

    /**
        * @return Parcel[] Returns an array of Parcel objects
    */
    public function findParcelsByEntryBag($entryBag): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.entryBag = :val')
            ->setParameter('val', $entryBag)
            ->orderBy('p.id', 'ASC')
            ->getQuery()
            ->getResult();
    }    
    
    /**
        * @return Parcel[] Returns an array of Parcel objects
    */
    public function findParcelsByExitBag($exitBag): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.exitBag = :val')
            ->setParameter('val', $exitBag)
            ->orderBy('p.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findParcelByCode(string $code): ?Parcel
    {
        return $this->createQueryBuilder('p')
            ->where('p.parcelBarCode = :code')
            ->setParameter('code', $code)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findByDestination(int $destinationId): array
    {
        return $this->createQueryBuilder('p')
            ->innerJoin('p.recipient', 'r')
            ->where('r.id = :destinationId')
            ->andWhere('p.exitBag IS NULL')
            ->setParameter('destinationId', $destinationId)
            ->orderBy('p.scanDate', 'DESC')
            ->getQuery()
            ->getResult();
    }    

//    /**
//     * @return Parcel[] Returns an array of Parcel objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('p.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Parcel
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
