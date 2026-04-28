<?php

namespace App\Controller\Admin;

use App\Entity\Emprunt;
use App\Repository\EmpruntRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route('/admin')]
class AdminController extends AbstractController
{
    #[Route('', name: 'admin_home')]
    public function home(): Response
    {
        return $this->render('admin/home.html.twig');
    }

    #[Route('/utilisateurs', name: 'admin_users')]
    public function utilisateurs(UserRepository $repo): Response
    {
        return $this->render('admin/users.html.twig', [
            'users' => $repo->findAll(),
        ]);
    }

    #[Route('/emprunts', name: 'admin_emprunts')]
    public function emprunts(EmpruntRepository $repo): Response
    {
        return $this->render('admin/emprunts.html.twig', [
            'emprunts' => $repo->findBy([], ['dateEmprunt' => 'DESC']),
        ]);
    }

    #[Route('/emprunts/{id}/rendre', name: 'admin_emprunt_rendre', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function rendre(Emprunt $emprunt, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('rendre' . $emprunt->getId(), $request->request->get('_token'))) {
            $emprunt->setStatut(Emprunt::STATUT_RENDU);
            $emprunt->getLivre()->setDisponible(true);
            $em->flush();
            $this->addFlash('success', 'Emprunt marqué comme rendu.');
        }
        return $this->redirectToRoute('admin_emprunts');
    }
}
