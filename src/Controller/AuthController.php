<?php

namespace App\Controller;

use App\Entity\Author;
use App\Form\AuthorType;
use App\Repository\AuthorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AuthController extends AbstractController
{
    #[Route('/auth', name: 'app_auth')]
    public function index(): Response
    {
        return $this->render('auth/index.html.twig', [
            'controller_name' => 'AuthController',
        ]);
    }
    #[Route('/auth-list', name: 'app_auth_list')]
    public function displayAuthors(AuthorRepository $authorRepository): Response
    {
        $authors = $authorRepository->findAll();
        return $this->render('auth/list.html.twig', [
            'authors' => $authors,
            'title' => 'Authors List',
        ]);
    }

    #[Route('/auth-add', name: 'app_auth_add')]
    public function addAuthor(Request $request, EntityManagerInterface $em)
    {
        $author = new Author();
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $author = $form->getData();
            $em->persist($author);
            $em->flush();
            return $this->redirectToRoute('app_auth_list');
        }
        return $this->render('auth/form.html.twig', [
            "title" => "Add Author",
            "form" => $form->createView(),
        ]);
    }
    #[Route('/auth-delete', name: 'app_auth_delete')]
    public function deleteAuthor(Request $request, EntityManagerInterface $em, AuthorRepository $authorRepository)
    {
        $id = $request->query->get('id');
        $author = $authorRepository->find($id);
        if ($author) {
            $em->remove($author);
            $em->flush();
        }
        return $this->redirectToRoute('app_auth_list');
    }
    #[Route('/auth-edit', name: 'app_auth_edit')]
    public function editAuthor(Request $request, EntityManagerInterface $em, AuthorRepository $authorRepository)
    {
        $id = $request->query->get('id');
        $author = $authorRepository->find($id);
        if (!$author) {
            return $this->redirectToRoute('app_auth_list');
        }
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $author = $form->getData();
            $em->persist($author);
            $em->flush();
            return $this->redirectToRoute('app_auth_list');
        }
        return $this->render('auth/form.html.twig', [
            "title" => "Edit Author",
            "form" => $form->createView(),
        ]);
    }
}
