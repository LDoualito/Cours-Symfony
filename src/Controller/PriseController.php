<?php

namespace App\Controller;

use App\Entity\Commentaire;
use App\Entity\Prise;
use App\Form\CommentaireType;
use App\Form\PriseType;
use App\Repository\PriseRepository;
use App\Service\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PriseController extends AbstractController
{
    #[Route('/prises/nouvelle', name: 'app_prise_nouvelle')]
    public function nouvelle(Request $request, EntityManagerInterface $em, FileUploader $fileUploader): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $prise = new Prise();
        $form = $this->createForm(PriseType::class, $prise);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // L'auteur n'est pas dans le formulaire : c'est l'utilisateur connecté
            $prise->setAuteur($this->getUser());

            $photoFile = $form->get('photo')->getData();
            if ($photoFile) {
                $prise->setPhoto($fileUploader->upload($photoFile));
            }

            $em->persist($prise);
            $em->flush();

            $this->addFlash('success', sprintf(
                'Prise enregistrée en base (id %d) : %s de %s kg à %s.',
                $prise->getId(),
                $prise->getEspece(),
                $prise->getPoids(),
                $prise->getSpot()->getNom()
            ));

            // On redirige après l'envoi : sinon, actualiser la page enregistrerait la prise une 2e fois
            return $this->redirectToRoute('app_prise_nouvelle');
        }

        return $this->render('prise/nouvelle.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/prises', name: 'app_prises')]
    public function liste(PriseRepository $priseRepository): Response
    {
        $prises = $priseRepository->findAll();

        return $this->render('prise/liste.html.twig', [
            'prises' => $prises,
        ]);
    }

    #[Route('/prises/{id}', name: 'app_prise_detail')]
    public function detail(Prise $prise, Request $request, EntityManagerInterface $em): Response
    {
        $commentaire = new Commentaire();
        $form = $this->createForm(CommentaireType::class, $commentaire);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Il faut être connecté pour commenter
            $this->denyAccessUnlessGranted('ROLE_USER');

            $commentaire->setPrise($prise);
            $commentaire->setAuteur($this->getUser());
            $commentaire->setCreatedAt(new \DateTimeImmutable());

            $em->persist($commentaire);
            $em->flush();

            return $this->redirectToRoute('app_prise_detail', ['id' => $prise->getId()]);
        }

        return $this->render('prise/detail.html.twig', [
            'prise' => $prise,
            'form' => $form,
        ]);
    }


    #[Route('/prises/{id}/modifier', name: 'app_prise_modifier')]
    public function modifier(Prise $prise, Request $request, EntityManagerInterface $em, FileUploader $fileUploader): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        // Seul l'auteur de la prise (ou un admin) a le droit de la modifier
        if ($prise->getAuteur() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Tu ne peux modifier que tes propres prises.');
        }

        $form = $this->createForm(PriseType::class, $prise);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Si aucune nouvelle photo n'est envoyée, on garde l'ancienne
            $photoFile = $form->get('photo')->getData();
            if ($photoFile) {
                $anciennePhoto = $prise->getPhoto();
                $prise->setPhoto($fileUploader->upload($photoFile));
                $fileUploader->delete($anciennePhoto);
            }

            $em->flush();

            return $this->redirectToRoute('app_prises');
        }

        return $this->render('prise/modifier.html.twig', [
            'form' => $form,
            'prise' => $prise,
        ]);
    }

    #[Route('/prises/{id}/supprimer', name: 'app_prise_supprimer', methods: ['POST'])]
    public function supprimer(Prise $prise, Request $request, EntityManagerInterface $em, FileUploader $fileUploader): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        // Même règle que pour la modification : l'auteur ou un admin
        if ($prise->getAuteur() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Tu ne peux supprimer que tes propres prises.');
        }

        // On vérifie le jeton CSRF envoyé par le formulaire de suppression
        if (!$this->isCsrfTokenValid('supprimer' . $prise->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $em->remove($prise);
        $em->flush();

        // On supprime aussi le fichier de la photo
        $fileUploader->delete($prise->getPhoto());

        return $this->redirectToRoute('app_prises');
    }

}
