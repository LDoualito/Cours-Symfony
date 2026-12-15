<?php

namespace App\Controller;

use App\Entity\Spot;
use App\Form\SpotType;
use App\Repository\SpotRepository;
use App\Service\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SpotController extends AbstractController
{
    #[Route('/spots', name: 'app_spots')]
    public function liste(SpotRepository $spotRepository): Response
    {
        $spots = $spotRepository->findAll();

        return $this->render('spot/liste.html.twig', [
            'spots' => $spots,
        ]);
    }

    // Attention : cette route doit être déclarée AVANT /spots/{id},
    // sinon Symfony croit que "nouveau" est un id
    #[Route('/spots/nouveau', name: 'app_spot_nouveau')]
    public function nouveau(Request $request, EntityManagerInterface $em, FileUploader $fileUploader): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $spot = new Spot();
        $form = $this->createForm(SpotType::class, $spot);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $photoFile = $form->get('photo')->getData();
            if ($photoFile) {
                $spot->setPhoto($fileUploader->upload($photoFile));
            }

            $em->persist($spot);
            $em->flush();

            return $this->redirectToRoute('app_spot_detail', ['id' => $spot->getId()]);
        }

        return $this->render('spot/nouveau.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/spots/{id}', name: 'app_spot_detail')]
    public function detail(Spot $spot): Response
    {
        return $this->render('spot/detail.html.twig', [
            'spot' => $spot,
        ]);
    }

    #[Route('/spots/{id}/modifier', name: 'app_spot_modifier')]
    public function modifier(Spot $spot, Request $request, EntityManagerInterface $em, FileUploader $fileUploader): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $form = $this->createForm(SpotType::class, $spot);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $photoFile = $form->get('photo')->getData();
            if ($photoFile) {
                $anciennePhoto = $spot->getPhoto();
                $spot->setPhoto($fileUploader->upload($photoFile));
                $fileUploader->delete($anciennePhoto);
            }

            // Le spot vient de la base, Doctrine le suit déjà : pas besoin de persist()
            $em->flush();

            return $this->redirectToRoute('app_spot_detail', ['id' => $spot->getId()]);
        }

        return $this->render('spot/modifier.html.twig', [
            'form' => $form,
            'spot' => $spot,
        ]);
    }

    #[Route('/spots/{id}/supprimer', name: 'app_spot_supprimer', methods: ['POST'])]
    public function supprimer(Spot $spot, Request $request, EntityManagerInterface $em, FileUploader $fileUploader): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if (!$this->isCsrfTokenValid('supprimer' . $spot->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        // On ne supprime pas un spot qui a encore des prises :
        // la clé étrangère dans la table prise ferait planter la requête
        if (count($spot->getPrises()) > 0) {
            return $this->redirectToRoute('app_spot_detail', ['id' => $spot->getId()]);
        }

        $em->remove($spot);
        $em->flush();

        // On supprime aussi le fichier de la photo
        $fileUploader->delete($spot->getPhoto());

        return $this->redirectToRoute('app_spots');
    }
}
