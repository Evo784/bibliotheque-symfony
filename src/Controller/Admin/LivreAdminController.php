<?php

namespace App\Controller\Admin;

use App\Entity\Livre;
use App\Form\LivreType;
use App\Repository\LivreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/livres')]
class LivreAdminController extends AbstractController
{
    #[Route('', name: 'admin_livre_index')]
    public function index(LivreRepository $repo): Response
    {
        return $this->render('admin/livre/index.html.twig', [
            'livres' => $repo->findBy([], ['titre' => 'ASC']),
        ]);
    }

    #[Route('/nouveau', name: 'admin_livre_new')]
    public function nouveau(Request $request, EntityManagerInterface $em): Response
    {
        $livre = new Livre();
        $form = $this->createForm(LivreType::class, $livre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($livre);
            $em->flush();
            $this->addFlash('success', 'Livre ajouté.');
            return $this->redirectToRoute('admin_livre_index');
        }

        return $this->render('admin/livre/form.html.twig', [
            'form' => $form,
            'titrePage' => 'Nouveau livre',
        ]);
    }

    #[Route('/{id}/modifier', name: 'admin_livre_edit', requirements: ['id' => '\d+'])]
    public function modifier(Livre $livre, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(LivreType::class, $livre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Livre modifié.');
            return $this->redirectToRoute('admin_livre_index');
        }

        return $this->render('admin/livre/form.html.twig', [
            'form' => $form,
            'titrePage' => 'Modifier le livre',
        ]);
    }

    #[Route('/{id}/supprimer', name: 'admin_livre_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function supprimer(Livre $livre, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $livre->getId(), $request->request->get('_token'))) {
            $em->remove($livre);
            $em->flush();
            $this->addFlash('success', 'Livre supprimé.');
        }
        return $this->redirectToRoute('admin_livre_index');
    }
}
