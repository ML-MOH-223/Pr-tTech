<?php

namespace App\Controller;

use App\Repository\CategorieRepository;
use App\Repository\MaterielRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MaterielController extends AbstractController
{
    #[Route('/materiels', name: 'materiel_index')]
    public function index(Request $request, MaterielRepository $repository, CategorieRepository $categories): Response
    {
        $categorie = (int) $request->query->getString('categorie');
        $etat = $request->query->getString('etat');
        $motCle = trim($request->query->getString('q'));

        return $this->render('materiel/index.html.twig', [
            'materiels' => $repository->findByFiltres($categorie, $etat, $motCle),
            'categories' => $categories->findBy([], ['libelle' => 'ASC']),
            'compteurs' => $categories->compterMateriels(), // la ligne ajoutée
            'categorie' => $categorie,
            'etat' => $etat,
            'motCle' => $motCle,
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