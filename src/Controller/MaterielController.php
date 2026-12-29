<?php

namespace App\Controller;

use App\Repository\MaterielRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MaterielController extends AbstractController
{
    #[Route('/materiels', name: 'materiel_index')]
    public function index(MaterielRepository $repository): Response
    {
        return $this->render('materiel/index.html.twig', [
            'materiels' => $repository->findAll(),
        ]);
    }

    #[Route('/materiels/{id}', name: 'materiel_show', requirements: ['id' => '\d+'])]
    public function show(int $id, MaterielRepository $repository): Response
    {
        $materiel = $repository->find($id) ?? throw $this->createNotFoundException('Matériel introuvable');

        return $this->render('materiel/show.html.twig', [
            'materiel' => $materiel,
        ]);
    }
}