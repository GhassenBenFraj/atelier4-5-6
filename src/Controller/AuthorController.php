<?php

namespace App\Controller;

use App\Repository\AuthorRepository;
use App\Entity\Author;
use App\Form\AuthorSearchType;
use App\Form\AuthorType;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AuthorController extends AbstractController
{
    #[Route('/authors/list', name: 'get_authors')]
    public function getAuthors(AuthorRepository $authorRepository): Response
    {
        $authors = $authorRepository->findAll();

        return $this->render('author/index.html.twig', ['authors' => $authors]);
    }


    #[Route('/author/ajout-statique', name : 'ajout_statique')]
    public function ajoutStatique(ManagerRegistry $mr) : Response
    {
        $entityManager = $mr->getManager();

        $author = new Author();
        $author->setUsername('George Orwell');
        $author->setEmail('george.orgell@gmail.com');
        $author->setNbBooks(0);

        $entityManager->persist($author);
        $entityManager->flush();

        return $this->redirectToRoute('get_authors');
    }

    #[Route('/author/new', name : 'insert_author')]
    public function addAuthor(Request $request, ManagerRegistry $mr) : Response
    {
        $author = new Author();

        $form = $this->createForm(AuthorType::class, $author);

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid())
        {
            $entityManager = $mr->getManager();
            $entityManager->persist($author);
            $entityManager->flush();

            return $this->redirectToRoute('get_authors');
        }

        return $this->render('author/add.html.twig', ['form' => $form->createView(),]);
    }

    #[Route('/author/edit/{id}', name: 'edit_author')]
    public function editAuthor(Request $request, ManagerRegistry $mr, int $id) 
    {
        $entityManager = $mr->getManager();
       
        $author = $entityManager->getRepository(Author::class)->find($id);

        if(!$author) 
        {
            throw $this->createNotFoundException('Autheur non trouvé');
        }

        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid())
        {
            $entityManager->persist($author);
            $entityManager->flush();
            return $this->redirectToRoute('get_authors');
        }

        return $this->render('author/edit.html.twig', ['form' => $form->createView(), 'auhtor' => $author]);
    }

    #[Route('/author/delete/{id}', name: 'delete_author')]
    public function deleteAuthor(Request $request, ManagerRegistry $mr, int $id) : Response
    {
        $entityManager = $mr->getManager();
        $author = $entityManager->getRepository(Author::class)->find($id);

        if(!$author) 
        {
            throw $this->createNotFoundException('Autheur non trouvé');
        }

        $entityManager->remove($author);
        $entityManager->flush();

        return $this->redirectToRoute('get_authors');
    }

    #[Route('/author/cleaup', name : 'author_cleanup')]
    public function authorCleanup(AuthorRepository $authorRepository) : Response 
    {
        
        $authorRepository->deleteAuthorWithNoBooks();


        return $this->redirectToRoute('get_authors');
    }


    #[Route('/authors/search', name : 'search_by_nb_books', methods : ['GET', 'POST'])]
    public function searchByNbBooks(Request $request, AuthorRepository $authorRepository) : Response
    {
        $form = $this->createForm(AuthorSearchType::class);
        $form->handleRequest($request);

        $authors = [];
        $searchPerformed = false;
        $minBooks = null;
        $maxBooks = null;

        if($form->isSubmitted() && $form->isValid())
        {
            $data = $form->getData();
            $minBooks = $data->getMinBooks();
            $maxBooks = $data->getMaxBooks();

            $authors = $authorRepository->findAuthorByNbBooks($minBooks, $maxBooks);

            $searchPerformed = true;
        }

        return $this->render('author/searchNbBooks.html.twig',
        [
            'form' => $form->createView(),
            'authors' => $authors,
            'searchPerformed' => $searchPerformed,
            'minBooks' => $minBooks,
            'maxBooks' => $maxBooks,
        ]);
    }

    #[Route('/authors/sort/email', name : 'authors_sorted_by_email')]
    public function authorsSortedByEmail(AuthorRepository $authorRepository) : Response
    {
        $authors = $authorRepository->listAuthorsByEmail();

        return $this->render('author/sort_by_email.html.twig', ['authors' => $authors]);
    }

}
