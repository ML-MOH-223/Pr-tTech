<?php

namespace App\Controller;

use App\Repository\CategorieRepository;
use App\Repository\EmprunteurRepository;
use App\Repository\EmpruntRepository;
use App\Repository\MaterielRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        MaterielRepository $materielRepository,
        EmpruntRepository $empruntRepository,
        CategorieRepository $categorieRepository,
        EmprunteurRepository $emprunteurRepository,
    ): Response {
        $materiels = $materielRepository->findAll();
        $totalMateriels = \count($materiels);

        $enService = 0;
        $enReparation = 0;
        $horsService = 0;
        $valeurTotale = 0.0;

        foreach ($materiels as $materiel) {
            $valeurTotale += (float) $materiel->getValeur();
            match ($materiel->getEtat()) {
                'en_service' => $enService++,
                'en_reparation' => $enReparation++,
                default => $horsService++,
            };
        }

        $empruntsEnCours = $empruntRepository->findBy(['dateRetour' => null], ['dateRetourPrevue' => 'ASC']);
        $retards = $empruntRepository->findRetards();
        $compteursCategories = $categorieRepository->compterMateriels();
        $totalEmprunteurs = $emprunteurRepository->count([]);
        $totalCategories = \count($compteursCategories);
        $materielsDisponibles = max(0, $enService - \count($empruntsEnCours));

        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
            'stats' => [
                'totalMateriels' => $totalMateriels,
                'enService' => $enService,
                'enReparation' => $enReparation,
                'horsService' => $horsService,
                'disponibles' => $materielsDisponibles,
                'empruntsEnCours' => \count($empruntsEnCours),
                'retards' => \count($retards),
                'emprunteurs' => $totalEmprunteurs,
                'categories' => $totalCategories,
                'valeurTotale' => $valeurTotale,
            ],
            'compteursCategories' => $compteursCategories,
            'empruntsEnCours' => \array_slice($empruntsEnCours, 0, 5),
            'retards' => \array_slice($retards, 0, 4),
        ]);
    }
}
