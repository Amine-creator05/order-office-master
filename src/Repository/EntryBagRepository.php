<?php

namespace App\Repository;

use App\Entity\EntryBag;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<EntryBag>
 *
 * @method EntryBag|null find($id, $lockMode = null, $lockVersion = null)
 * @method EntryBag|null findOneBy(array $criteria, array $orderBy = null)
 * @method EntryBag[]    findAll()
 * @method EntryBag[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class EntryBagRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EntryBag::class);
    }

    public function findLastLotCode(): ?string
    {
        $entryBag = $this->findOneBy([], ['id' => 'DESC']);
        return $entryBag ? $entryBag->getLotCode() : null;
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
//     * @return EntryBag[] Returns an array of EntryBag objects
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

//    public function findOneBySomeField($value): ?EntryBag
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
