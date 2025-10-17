<?php

namespace App\Controller;

use App\Entity\Author;
use App\Form\AuthorType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AuthorController extends AbstractController
{
    // ➕ Ajouter un auteur statique
    #[Route('/authors/add-static', name: 'author_add_static')]
    public function addStatic(EntityManagerInterface $entityManager): Response
    {
        $author = new Author();
        $author->setUsername('Albert Camus');
        $author->setEmail('albert.camus@gmail.com');

        $entityManager->persist($author);
        $entityManager->flush();

        return new Response('Auteur ajouté avec succès : ' . $author->getUsername());
    }

    // 📋 Liste des auteurs
    #[Route('/authors', name: 'author_list')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $authors = $entityManager->getRepository(Author::class)->findAll();

        return $this->render('author/index.html.twig', [
            'authors' => $authors,
        ]);
    }

    // 📝 Ajouter un auteur via formulaire
    #[Route('/author/add', name: 'author_add')]
    public function add(Request $request, EntityManagerInterface $em): Response
    {
        $author = new Author();
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($author);
            $em->flush();

            $this->addFlash('success', 'Auteur ajouté avec succès ✅');
            return $this->redirectToRoute('author_list');
        }

        return $this->render('author/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    // ✏️ Éditer un auteur
    #[Route('/author/edit/{id}', name: 'author_edit')]
    public function edit(Author $author, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(AuthorType::class, $author);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush(); // Met à jour l'auteur
            $this->addFlash('success', 'Auteur modifié avec succès ✏️');
            return $this->redirectToRoute('author_list');
        }

        return $this->render('author/edit.html.twig', [
            'form' => $form->createView(),
            'author' => $author,
        ]);
    }

    // ❌ Supprimer un auteur
    #[Route('/author/delete/{id}', name: 'author_delete')]
    public function delete(Author $author, EntityManagerInterface $em): Response
    {
        $em->remove($author);
        $em->flush();

        $this->addFlash('success', 'Auteur supprimé avec succès ❌');
        return $this->redirectToRoute('author_list');
    }
}
