<?php

namespace App\Controller;

use App\Entity\Emprunt;
use App\Entity\Livre;
use App\Form\EmpruntType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class CompteController extends AbstractController
{
    #[Route('/mon-compte', name: 'app_compte')]
    public function profil(): Response
    {
        return $this->render('compte/profil.html.twig', [
            'user' => $this->getUser(),
        ]);
    }

    #[Route('/mon-compte/emprunts', name: 'app_mes_emprunts')]
    public function emprunts(): Response
    {
        return $this->render('compte/emprunts.html.twig', [
            'emprunts' => $this->getUser()->getEmprunts(),
        ]);
    }

    #[Route('/emprunter/{id}', name: 'app_emprunter', requirements: ['id' => '\d+'])]
    public function emprunter(Livre $livre, Request $request, EntityManagerInterface $em): Response
    {
        if (!$livre->isDisponible()) {
            $this->addFlash('danger', 'Ce livre n\'est pas disponible.');
            return $this->redirectToRoute('app_livre_detail', ['id' => $livre->getId()]);
        }

        $emprunt = new Emprunt();
        $emprunt->setDateEmprunt(new \DateTime());
        $emprunt->setDateRetourPrevue(new \DateTime('+14 days'));

        $form = $this->createForm(EmpruntType::class, $emprunt);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $emprunt->setUtilisateur($this->getUser());
            $emprunt->setLivre($livre);
            $livre->setDisponible(false);
            $em->persist($emprunt);
            $em->flush();

            $this->addFlash('success', 'Livre emprunté avec succès.');
            return $this->redirectToRoute('app_mes_emprunts');
        }

        return $this->render('compte/emprunter.html.twig', [
            'form' => $form,
            'livre' => $livre,
        ]);
    }
}
