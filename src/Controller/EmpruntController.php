<?php

namespace App\Controller;

use App\Entity\Emprunt;
use App\Form\EmpruntType;
use App\Repository\EmpruntRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EmpruntController extends AbstractController
{
    #[Route('/emprunts', name: 'emprunt_index')]
    public function index(Request $request, EmpruntRepository $repository, EntityManagerInterface $em): Response
    {
        $emprunt = (new Emprunt())->setDateEmprunt(new \DateTimeImmutable('today'));
        $form = $this->createForm(EmpruntType::class, $emprunt);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $materiel = $emprunt->getMateriel();

            // Règles métier
            if ($materiel->getEtat() !== 'en_service') {
                $form->get('materiel')->addError(new FormError('Ce matériel est en réparation ou hors service.'));
            } elseif ($repository->count(['materiel' => $materiel, 'dateRetour' => null]) > 0) {
                $form->get('materiel')->addError(new FormError('Ce matériel est déjà emprunté.'));
            } else {
                $em->persist($emprunt);
                $em->flush();
                $this->addFlash('success', 'Emprunt enregistré.');

                return $this->redirectToRoute('emprunt_index');
            }
        }

        return $this->render('emprunt/index.html.twig', [
            'form' => $form,
            'emprunts' => $repository->findBy(['dateRetour' => null], ['dateRetourPrevue' => 'ASC']),
        ]);
    }

    #[Route('/emprunts/{id}/retour', name: 'emprunt_retour', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function retour(int $id, Request $request, EmpruntRepository $repository, EntityManagerInterface $em): Response
    {
        $emprunt = $repository->find($id) ?? throw $this->createNotFoundException();

        if (!$this->isCsrfTokenValid('retour'.$id, $request->getPayload()->getString('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide');
        }

        if ($emprunt->getDateRetour() === null) {
            $emprunt->setDateRetour(new \DateTimeImmutable('today'));
            $em->flush();
            $this->addFlash('success', 'Retour enregistré.');
        }

        return $this->redirectToRoute('emprunt_index');
    }

    #[Route('/emprunts/retards', name: 'emprunt_retards')]
    public function retards(EmpruntRepository $repository): Response
    {
        return $this->render('emprunt/retards.html.twig', [
            'emprunts' => $repository->findRetards(),
        ]);
    }
}