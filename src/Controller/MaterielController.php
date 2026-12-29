<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MaterielController extends AbstractController
{
    // Données fictives, remplacées par la base au jalon 3
    private const MATERIELS = [
        1 => ['reference' => 'PC-001', 'nom' => 'Ordinateur portable', 'etat' => 'en_service'],
        2 => ['reference' => 'CAM-001', 'nom' => 'Caméra', 'etat' => 'en_reparation'],
        3 => ['reference' => 'VP-001', 'nom' => 'Vidéoprojecteur', 'etat' => 'en_service'],
        4 => ['reference' => 'KIT-001', 'nom' => 'Kit réseau', 'etat' => 'hors_service'],
        5 => ['reference' => 'PC-002', 'nom' => 'Ordinateur portable', 'etat' => 'en_service'],
    ];

    #[Route('/materiels', name: 'materiel_index')]
    public function index(): Response
    {
        return $this->render('materiel/index.html.twig', [
            'materiels' => self::MATERIELS,
        ]);
    }

    #[Route('/materiels/{id}', name: 'materiel_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $materiel = self::MATERIELS[$id] ?? throw $this->createNotFoundException('Matériel introuvable');

        return $this->render('materiel/show.html.twig', [
            'materiel' => $materiel,
        ]);
    }
}