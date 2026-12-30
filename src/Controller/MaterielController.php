<?php

namespace App\Controller;

use App\Entity\Materiel;
use App\Form\MaterielType;
use App\Repository\CategorieRepository;
use App\Repository\MaterielRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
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
            'compteurs' => $categories->compterMateriels(),
            'categorie' => $categorie,
            'etat' => $etat,
            'motCle' => $motCle,
        ]);
    }

    #[Route('/materiels/nouveau', name: 'materiel_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        return $this->formulaire(new Materiel(), $request, $em);
    }

    #[Route('/materiels/{id}/modifier', name: 'materiel_edit', requirements: ['id' => '\d+'])]
    public function edit(int $id, Request $request, MaterielRepository $repository, EntityManagerInterface $em): Response
    {
        $materiel = $repository->find($id) ?? throw $this->createNotFoundException();

        return $this->formulaire($materiel, $request, $em);
    }

    #[Route('/materiels/{id}', name: 'materiel_show', requirements: ['id' => '\d+'])]
    public function show(int $id, MaterielRepository $repository): Response
    {
        $materiel = $repository->find($id) ?? throw $this->createNotFoundException('Matériel introuvable');

        return $this->render('materiel/show.html.twig', ['materiel' => $materiel]);
    }

    #[Route('/materiels/{id}/supprimer', name: 'materiel_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id, Request $request, MaterielRepository $repository, EntityManagerInterface $em): Response
    {
        $materiel = $repository->find($id) ?? throw $this->createNotFoundException();

        if (!$this->isCsrfTokenValid('delete'.$id, $request->getPayload()->getString('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide');
        }

        if (!$materiel->getEmprunts()->isEmpty()) {
            $this->addFlash('danger', 'Suppression impossible : ce matériel possède des emprunts.');

            return $this->redirectToRoute('materiel_show', ['id' => $id]);
        }

        $oldImage = $materiel->getImage();
        $em->remove($materiel);
        $em->flush();

        if ($oldImage) {
            $path = $this->getUploadDir().'/'.basename($oldImage);
            if (is_file($path)) {
                @unlink($path);
            }
        }

        $this->addFlash('success', 'Matériel supprimé.');

        return $this->redirectToRoute('materiel_index');
    }

    private function formulaire(Materiel $materiel, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(MaterielType::class, $materiel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $imageFile = $form->get('imageFile')->getData();
            if ($imageFile instanceof UploadedFile) {
                $uploadDir = $this->getUploadDir();
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }

                $info = @getimagesize($imageFile->getPathname());
                $extension = match ($info[2] ?? null) {
                    \IMAGETYPE_PNG => 'png',
                    \IMAGETYPE_WEBP => 'webp',
                    default => 'jpg',
                };
                $filename = bin2hex(random_bytes(8)).'.'.$extension;
                $imageFile->move($uploadDir, $filename);

                $oldImage = $materiel->getImage();
                if ($oldImage) {
                    $oldPath = $uploadDir.'/'.basename($oldImage);
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                $materiel->setImage($filename);
            }

            $em->persist($materiel);
            $em->flush();
            $this->addFlash('success', 'Matériel enregistré.');

            return $this->redirectToRoute('materiel_show', ['id' => $materiel->getId()]);
        }

        return $this->render('materiel/form.html.twig', ['form' => $form]);
    }

    private function getUploadDir(): string
    {
        return $this->getParameter('kernel.project_dir').'/public/uploads/materiels';
    }
}