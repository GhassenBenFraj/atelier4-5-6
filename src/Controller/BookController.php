<?php

namespace App\Controller;

use App\Entity\Book;
use App\Entity\Author;
use App\Form\BookType;
use App\Form\BookSearchType;
use App\Model\BookSearchByRef;
use App\Repository\BookRepository;
use App\Repository\AuthorRepository;
use Doctrine\Persistence\ManagerRegistry;
use Dom\Entity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BookController extends AbstractController
{
    #[Route('/books/list', name: 'get_books')]
    public function list(Request $request, BookRepository $bookRepository): Response
    {
        // Créer l'objet de recherche
        $bookSearch = new BookSearchByRef();
        
        // Formulaire de recherche
        $searchForm = $this->createForm(BookSearchType::class, $bookSearch);
        $searchForm->handleRequest($request);

        $books = [];
        $searchPerformed = false;

        if ($searchForm->isSubmitted() && $searchForm->isValid()) {
            // Si le formulaire de recherche est soumis
            $ref = $bookSearch->getRef();
            
            if (!empty($ref)) {
                $books = $bookRepository->searchBookByRef($ref);
                $searchPerformed = true;
            } else {
                $books = $bookRepository->findAll();
            }
        } else {
            // Sinon, afficher tous les livres
            $books = $bookRepository->findAll();
        }

        // Compter les livres publiés et non publiés
        $publishedCount = $bookRepository->count(['published' => true]);
        $unpublishedCount = $bookRepository->count(['published' => false]);
        $totalCount = $publishedCount + $unpublishedCount;

        return $this->render('book/index.html.twig', [
            'books' => $books,
            'searchForm' => $searchForm->createView(),
            'searchPerformed' => $searchPerformed,
            'bookSearch' => $bookSearch,
            'publishedCount' => $publishedCount,
            'unpublishedCount' => $unpublishedCount,
            'totalCount' => $totalCount,
        ]);
    }

    #[Route('/book/new', name: 'insert_book')]
    public function addBook(Request $request, ManagerRegistry $mr, AuthorRepository $authorRepository) : Response
    {
        $book = new Book();

        $book->setPublished(True);

        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        $entityManager = $mr->getManager();

        if($form->isSubmitted() && $form->isValid())
        {
            $author = $book->getAuthor();
            if($author) 
            {
                $currentNbBook = $author->getNbBooks();
                $author->setNbBooks($currentNbBook + 1);
                $entityManager->persist($author);
            }
            
            $entityManager->persist($book);
            $entityManager->flush();

            return $this->redirectToRoute('get_books');
        }

        return $this->render('book/add.html.twig', ['form'=>$form->createView()]);
    }

    #[Route('books/list/published', name : 'get_published_books')]
    public function publishedBooks(BookRepository $bookRepository) : Response
    {
        $publishedBooks = $bookRepository->findBy(['published' => True]);

        $publishedCount = $bookRepository->count(['published' => True]);
        $unpublishedCount = $bookRepository->count(['published' => FALSE]);
        $totalCount = $publishedCount + $unpublishedCount;

        return $this->render('book/published.html.twig',
            [
                'books' => $publishedBooks,
                'publishedCount' => $publishedCount,
                'unpublishedCount' => $unpublishedCount,
                'totalCount' => $totalCount
            ]
        );
    }

    #[Route('/book/edit/{id}', name : 'edit_book')]
    public function editBook(Request $request, ManagerRegistry $mr, int $id) : Response
    {
        $entityManager = $mr->getManager();
        $book = $entityManager->getRepository(Book::class)->find($id);

        if(!$book)
        {
            throw $this->createNotFoundException('Livre non trouvé!');
        }

        $oldAuthor = $book->getAuthor();

        
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);
        
        if($form->isSubmitted() && $form->isValid())
            {
                $newAuthor = $book->getAuthor();
                if ($oldAuthor && $oldAuthor->getId() !== $newAuthor->getId()) {
                   // Décrémenter l'ancien auteur
                   $oldNbBooks = $oldAuthor->getNbBooks();
                   $oldAuthor->setNbBooks(max(0, $oldNbBooks - 1));
                   $entityManager->persist($oldAuthor);
                   
                   // Incrémenter le nouvel auteur
                   $newNbBooks = $newAuthor->getNbBooks();
                   $newAuthor->setNbBooks($newNbBooks + 1);
                   $entityManager->persist($newAuthor);
               }
        

            $entityManager->flush();
            return $this->redirectToRoute('get_books');
        }

        return $this->render('book/edit.html.twig', ['form'=> $form->createView(), 'book'=>$book]);
    }

    #[Route('/book/delete/{id}', name : 'delete_book')]
    public function deleteBook(Request $request, ManagerRegistry $mr, int $id) : Response
    {
        $entityManager = $mr->getManager();
        $book = $entityManager->getRepository(Book::class)->find($id);

        if(!$book)
        {
            throw $this->createNotFoundException('Livre non trouvé!');
        }

        $author = $book->getAuthor();

        if ($author) 
        {
            $currentNbBooks = $author->getNbBooks();
            $author->setNbBooks(max(0, $currentNbBooks - 1));
            $entityManager->persist($author);
        }
        
        $entityManager->remove($book);
        $entityManager->flush();
    
        return $this->redirectToRoute('get_books');        
    }

    #[Route('/book/details/{id}', name : 'book_details')]
    public function show(BookRepository $bookRepository, int $id)
    {
        $book = $bookRepository->find($id);

        if (!$book) {
            throw $this->createNotFoundException('Livre non trouvé');
        }

        return $this->render('book/details.html.twig', ['book' => $book]);
    }

    #[Route('/books/stats/romance', name : 'romance_stats')]
    public function romanceStats(BookRepository $bookRepository) : Response
    {
        $romanceStats = $bookRepository ->countRomanceBooks();

        return $this->render('book/romance.html.twig', ['romanceStats' => $romanceStats]);
    }

    #[Route('books/list/date-range', name : 'books_by_date_range')]
    public function booksDateRange(BookRepository $bookRepository) : Response 
    {
        $startDate = new \DateTime('2014-01-01');
        $endDate = new \DateTime('2018-12-31');

        $books = $bookRepository->findBooksInterval($startDate, $endDate);

        return $this->render('book/date-range.html.twig', ['books' => $books, 'startDate' => $startDate, 'endDate' => $endDate]);
    }


    #[Route('/book/sort/author', name: 'books_sorted_by_author')]
    public function listSortedByAuthor(BookRepository $bookRepository): Response
    {
        $books = $bookRepository->booksListByAuthors();

        return $this->render('book/sorted_by_author.html.twig', ['books' => $books,]);
    }

    #[Route('/book/before-2023/popular', name: 'books_at_least_ten_authors_before_2023')]
    public function popularAuthorsBefore2023(BookRepository $bookRepository): Response
    {
        $books = $bookRepository->findBooksBefore2023WithAtLeastTenAuthors();

        return $this->render('book/popular_authors_before_2023.html.twig', [
            'books' => $books,
        ]);
    }

    #[Route('/book/update/category', name: 'book_update_categories')]
    public function updateCategories(BookRepository $bookRepository): Response
    {

        $bookRepository->updateScienceFictionToRomance();
        
        return $this->redirectToRoute('get_books');
    }



}
