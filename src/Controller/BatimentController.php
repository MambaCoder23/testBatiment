<?php

namespace App\Controller;

use App\Form\AddEditBatimentType;
use App\Entity\Batiment;
use App\Entity\BatimentKhalilBoujemaa;
use App\Repository\BatimentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BatimentController extends AbstractController
{
    #[Route('/batiment/list', name: 'app_batiment_list')]
    public function listBatiment(EntityManagerInterface $em): Response
    {
        $batiments = $em->getRepository(BatimentKhalilBoujemaa::class)->findAll();
        return $this->render('batiment/list.html.twig', [
            'batiments' => $batiments,
        ]);
    }
    #[Route('/batiment/create', name: 'app_batiment_create')]
    public function createBatiment(Request $request, EntityManagerInterface $em): Response
    {
        $batiment = new BatimentKhalilBoujemaa();
        $form = $this->createForm(AddEditBatimentType::class, $batiment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($batiment);
            $em->flush();

            return $this->redirectToRoute('app_batiment_list');
        }

        return $this->render('batiment/form.html.twig', [
            'title' => 'Create Batiment',
            'form' => $form,
        ]);
    }
    #[Route('/batiment/update/{id}', name: 'app_batiment_update')]
    public function editBatiment(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $batiment = $em->getRepository(BatimentKhalilBoujemaa::class)->find($id);
        $form = $this->createForm(AddEditBatimentType::class, $batiment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('app_batiment_list');
        }

        return $this->render('batiment/form.html.twig', [
            'title' => 'Edit Batiment',
            'form' => $form,
        ]);
    }
    #[Route('/batiment/delete/{id}', name: 'app_batiment_delete')]
    public function deleteBatiment(int $id, EntityManagerInterface $em): Response
    {
        $batiment = $em->getRepository(BatimentKhalilBoujemaa::class)->find($id);
        if ($batiment) {
            $em->remove($batiment);
            $em->flush();
        }
        return $this->redirectToRoute('app_batiment_list');
    }
    #[Route('/batiment/details/{id}', name: 'app_batiment_details')]
    public function detailsBatiment(int $id, EntityManagerInterface $em): Response
    {
        $batiment = $em->getRepository(BatimentKhalilBoujemaa::class)->find($id);
        return $this->render('batiment/details.html.twig', [
            'batiment' => $batiment,
        ]);
    }
}
