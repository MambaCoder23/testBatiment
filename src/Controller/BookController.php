<?php

namespace App\Controller;

use App\Entity\Book;
use App\Form\BookType;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BookController extends AbstractController
{
    #[Route('/book', name: 'app_book')]
    public function index(): Response
    {
        return $this->render('book/index.html.twig', [
            'controller_name' => 'BookController',
        ]);
    }
    #[Route('/book-add', name: 'app_book_add')]
    public function addBook(Request $request, EntityManagerInterface $em): Response
    {
        $book = new Book();
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $book = $form->getData();
            $em->persist($book);
            $em->flush();

            return $this->redirectToRoute('app_book_list');
        }

        return $this->render('book/form.html.twig', [
            'title' => 'Add Book',
            'form' => $form->createView(),
        ]);
    }
    #[Route('/book-list', name: 'app_book_list')]
    public function displayBooks(BookRepository $bookRepository): Response
    {
        $books = $bookRepository->findAll();
        return $this->render('book/list.html.twig', [
            'books' => $books,
            'title' => 'Books List',
        ]);
    }
    #[Route('/book-delete', name: 'app_book_delete')]
    public function deleteBook(Request $request, EntityManagerInterface $em, BookRepository $bookRepository): Response
    {
        $id = $request->query->get('id');
        $book = $bookRepository->find($id);
        if ($book) {
            $em->remove($book);
            $em->flush();
        }
        return $this->redirectToRoute('app_book_list');
    }
    #[Route('/book-edit', name: 'app_book_edit')]
    public function editBook(Request $request, EntityManagerInterface $em, BookRepository $bookRepository): Response
    {
        $id = $request->query->get('id');
        $book = $bookRepository->find($id);
        if (!$book) {
            return $this->redirectToRoute('app_book_list');
        }
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $book = $form->getData();
            $em->persist($book);
            $em->flush();
            return $this->redirectToRoute('app_book_list');
        }
        return $this->render('book/form.html.twig', [
            "title" => "Edit Book",
            "form" => $form->createView(),
        ]);
    }
}
