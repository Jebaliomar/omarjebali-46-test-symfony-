<?php

namespace App\Controller;

use App\Entity\Gardenomarjebali;
use App\Form\GradenType;
use App\Repository\GardenomarjebaliRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GradenomarjebaliController extends AbstractController
{
    #[Route('/gradenomarjebali', name: 'app_gradenomarjebali_index')]
    public function index(): Response
    {
        return $this->render('gradenomarjebali/index.html.twig', [
            'controller_name' => 'GradenomarjebaliController',
        ]);
    }

    #[Route('/gradenomarjebali/list', name: 'app_gradenomarjebali_list')]
    public function list(GardenomarjebaliRepository $repo): Response
    {
        $gardens = $repo->findAll();
        return $this->render('gradenomarjebali/list.html.twig', [
            'gardens' => $gardens,
        ]);
    }

    #[Route('/gradenomarjebali/details/{id}', name: 'app_gradenomarjebali_details')]
    public function details($id, GardenomarjebaliRepository $repo): Response
    {
        $garden = $repo->find($id);
        if (!$garden) {
            throw $this->createNotFoundException('Garden not found');
        }

        return $this->render('gradenomarjebali/details.html.twig', [
            'garden' => $garden,
            'title' => 'Garden Details',
        ]);
    }

   #[Route('/gradenomarjebali/create', name: 'app_gradenomarjebali_create')]
public function createGarden(Request $request, EntityManagerInterface $em)
{
    $garden = new Gardenomarjebali();
    $form = $this->createForm(GradenType::class, $garden);

    $form->handleRequest($request);

    if ($form->isSubmitted()) {
        dump($garden); 
        $em->persist($garden);
        $em->flush();
        return $this->redirectToRoute('app_gradenomarjebali_list');
    }

    return $this->render('gradenomarjebali/form.html.twig', [
        "title" => "Create a new Garden",
        "form" => $form 
    ]);
}


   #[Route('/gradenomarjebali/update/{id}', name: 'app_gradenomarjebali_update')]
public function updateGarden($id, Request $request, GardenomarjebaliRepository $repo, EntityManagerInterface $em)
{
    $garden = $repo->find($id);
    if (!$garden) {
        throw $this->createNotFoundException('Garden not found');
    }

    $form = $this->createForm(GradenType::class, $garden);
    $form->handleRequest($request);

    if ($form->isSubmitted()) {
        dump($garden); 
        $em->flush();
        return $this->redirectToRoute('app_gradenomarjebali_list');
    }

    return $this->render('gradenomarjebali/form.html.twig', [
        "title" => "Update Garden",
        "form" => $form 
    ]);
}


    #[Route('/gradenomarjebali/delete/{id}', name: 'app_gradenomarjebali_delete')]
    public function delete($id, GardenomarjebaliRepository $repo, EntityManagerInterface $em): Response
    {
        $garden = $repo->find($id);
        if ($garden) {
            $em->remove($garden);
            $em->flush();
        }
        return $this->redirectToRoute('app_gradenomarjebali_list');
    }
}
