<?php

namespace App\Controller;

use App\Entity\UsineBahaajili;
use App\Form\AddEditUsineBahaajiliType;
use App\Repository\UsineBahaajiliRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class UsineBahaajiliController extends AbstractController
{
    #[Route('/usine/bahaajili', name: 'app_usine_bahaajili')]
    public function index(): Response
    {
        return $this->render('usine_bahaajili/index.html.twig');
    }

    #[Route('/usine/bahaajili/list', name: 'app_usine_list')]
    public function usineList(UsineBahaajiliRepository $usineRepository): Response
    {
        return $this->render('usine_bahaajili/list.html.twig', [
            'usines' => $usineRepository->findAll(),
        ]);
    }

    #[Route('/usine/bahaajili/details/{id}', name: 'app_usine_details')]
    public function usineDetails(int $id, UsineBahaajiliRepository $usineRepository): Response
    {
        $usine = $usineRepository->find($id);

        if (!$usine) {
            throw $this->createNotFoundException('Usine non trouvée');
        }

        return $this->render('usine_bahaajili/details.html.twig', [
            'usine' => $usine,
        ]);
    }

    #[Route('/usine/bahaajili/create', name: 'app_usine_create')]
    public function createUsine(Request $request, EntityManagerInterface $em): Response
    {
        $usine = new UsineBahaajili();
        $form = $this->createForm(AddEditUsineBahaajiliType::class, $usine);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($usine);
            $em->flush();

            return $this->redirectToRoute('app_usine_list');
        }

        return $this->render('usine_bahaajili/create.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/usine/bahaajili/edit/{id}', name: 'app_usine_edit')]
    public function editUsine(int $id, Request $request, UsineBahaajiliRepository $usineRepository, EntityManagerInterface $em): Response
    {
        $usine = $usineRepository->find($id);

        if (!$usine) {
            throw $this->createNotFoundException('Usine non trouvée');
        }

        $form = $this->createForm(AddEditUsineBahaajiliType::class, $usine);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            return $this->redirectToRoute('app_usine_list');
        }

        return $this->render('usine_bahaajili/edit.html.twig', [
            'form' => $form->createView(),
            'usine' => $usine
        ]);
    }

    #[Route('/usine/bahaajili/delete/{id}', name: 'app_usine_delete', methods: ['POST'])]
    public function deleteUsine(int $id, Request $request, UsineBahaajiliRepository $usineRepository, EntityManagerInterface $em): Response
    {
        $usine = $usineRepository->find($id);

        if (!$usine) {
            throw $this->createNotFoundException('Usine non trouvée');
        }

        
        if ($this->isCsrfTokenValid('delete'.$usine->getId(), $request->request->get('_token'))) {
            $em->remove($usine);
            $em->flush();
        }

        return $this->redirectToRoute('app_usine_list');
    }
}
