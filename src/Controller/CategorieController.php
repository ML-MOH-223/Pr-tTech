<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Form\CategorieType;
use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CategorieController extends AbstractController
{
    #[Route('/categories', name: 'categorie_index')]
    public function index(Request $request, CategorieRepository $repository, EntityManagerInterface $em): Response
    {
        $categorie = new Categorie();
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($categorie);
            $em->flush();
            $this->addFlash('success', 'Catégorie ajoutée.');

            return $this->redirectToRoute('categorie_index');
        }

        return $this->render('categorie/index.html.twig', [
            'form' => $form,
            'categories' => $repository->findBy([], ['libelle' => 'ASC']),
        ]);
    }

    #[Route('/categories/{id}/supprimer', name: 'categorie_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id, Request $request, CategorieRepository $repository, EntityManagerInterface $em): Response
    {
        $categorie = $repository->find($id) ?? throw $this->createNotFoundException();

        if (!$this->isCsrfTokenValid('delete_categorie'.$id, $request->getPayload()->getString('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide');
        }

        if (!$categorie->getMateriels()->isEmpty()) {
            $this->addFlash('danger', 'Suppression impossible : cette catégorie contient encore du matériel.');

            return $this->redirectToRoute('categorie_index');
        }

        $em->remove($categorie);
        $em->flush();
        $this->addFlash('success', 'Catégorie supprimée.');

        return $this->redirectToRoute('categorie_index');
    }
}