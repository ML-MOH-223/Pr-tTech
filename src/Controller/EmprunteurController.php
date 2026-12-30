<?php

namespace App\Controller;

use App\Entity\Emprunteur;
use App\Form\EmprunteurType;
use App\Repository\EmprunteurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EmprunteurController extends AbstractController
{
    #[Route('/emprunteurs', name: 'emprunteur_index')]
    public function index(Request $request, EmprunteurRepository $repository, EntityManagerInterface $em): Response
    {
        $emprunteur = new Emprunteur();
        $form = $this->createForm(EmprunteurType::class, $emprunteur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($emprunteur);
            $em->flush();
            $this->addFlash('success', 'Emprunteur ajouté.');

            return $this->redirectToRoute('emprunteur_index');
        }

        return $this->render('emprunteur/index.html.twig', [
            'form' => $form,
            'emprunteurs' => $repository->findBy([], ['nom' => 'ASC']),
        ]);
    }

    #[Route('/emprunteurs/{id}/supprimer', name: 'emprunteur_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id, Request $request, EmprunteurRepository $repository, EntityManagerInterface $em): Response
    {
        $emprunteur = $repository->find($id) ?? throw $this->createNotFoundException();

        if (!$this->isCsrfTokenValid('delete_emprunteur'.$id, $request->getPayload()->getString('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide');
        }

        if (!$emprunteur->getEmprunts()->isEmpty()) {
            $this->addFlash('danger', 'Suppression impossible : cet emprunteur possède des emprunts enregistrés.');

            return $this->redirectToRoute('emprunteur_index');
        }

        $em->remove($emprunteur);
        $em->flush();
        $this->addFlash('success', 'Emprunteur supprimé.');

        return $this->redirectToRoute('emprunteur_index');
    }
}