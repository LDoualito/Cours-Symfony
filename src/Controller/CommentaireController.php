<?php

namespace App\Controller;

use App\Entity\Commentaire;
use App\Form\CommentaireType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CommentaireController extends AbstractController
{
    #[Route('/commentaires/{id}/modifier', name: 'app_commentaire_modifier')]
    public function modifier(Commentaire $commentaire, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        if ($commentaire->getAuteur() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Tu ne peux modifier que tes propres commentaires.');
        }

        $form = $this->createForm(CommentaireType::class, $commentaire);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('app_prise_detail', ['id' => $commentaire->getPrise()->getId()]);
        }

        return $this->render('commentaire/modifier.html.twig', [
            'form' => $form,
            'commentaire' => $commentaire,
        ]);
    }

    #[Route('/commentaires/{id}/supprimer', name: 'app_commentaire_supprimer', methods: ['POST'])]
    public function supprimer(Commentaire $commentaire, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        if ($commentaire->getAuteur() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Tu ne peux supprimer que tes propres commentaires.');
        }

        if (!$this->isCsrfTokenValid('supprimer_commentaire' . $commentaire->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        // On garde l'id de la prise avant de supprimer, pour la redirection
        $priseId = $commentaire->getPrise()->getId();

        $em->remove($commentaire);
        $em->flush();

        return $this->redirectToRoute('app_prise_detail', ['id' => $priseId]);
    }
}
