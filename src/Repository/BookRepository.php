<?php

namespace App\Repository;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

//    /**
//     * @return Book[] Returns an array of Book objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('b.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Book
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

    public function countRomanceBooks(): int
    {
        return $this->createQueryBuilder('b')
            ->select('COUNT(b.id)')
            ->where('b.category = :category')
            ->setParameter('category', 'Romance')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findBooksInterval(\DateTimeInterface $startDate, \DateTimeInterface $endDate) : array
    {
        return $this->createQueryBuilder('b')
            ->where('b.publication_date BETWEEN :startDate AND :endDate')
            ->andWhere('b.published = true')
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->orderBy('b.publication_date', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function searchBookByRef(string $ref) : array
    {
        return $this->createQueryBuilder('b')
            ->where('b.ref LIKE :ref')
            ->setParameter('ref', '%' . $ref .'%')
            ->orderBy('b.title', 'ASC')
            ->getQuery()
            ->getResult();
    }

        public function booksListByAuthors(): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.author', 'a') 
            ->addSelect('a')            
            ->orderBy('a.username', 'ASC')
            ->addOrderBy('b.title', 'ASC')  
            ->getQuery()
            ->getResult();
    }


    public function findBooksBefore2023WithAtLeastTenAuthors() : array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.author', 'a')
            ->addSelect('a')
            ->where('b.publication_date < :date')
            ->andWhere('a.nb_books > :num')
            ->andWhere('b.published = true')
            ->setParameter('date', new \DateTime('2023-01-01'))
            ->setParameter('num', 10)
            ->orderBy('a.username', 'ASC')
            ->addOrderBy('b.publication_date', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function updateScienceFictionToRomance(): int
    {
        return $this->createQueryBuilder('b')
            ->update()
            ->set('b.category', ':newCategory')
            ->where('b.category = :oldCategory')
            ->setParameter('newCategory', 'Romance')
            ->setParameter('oldCategory', 'Science-Fiction')
            ->getQuery()
            ->execute();
    }

}
