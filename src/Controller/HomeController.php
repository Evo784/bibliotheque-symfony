<?php

namespace App\Controller;

use App\Repository\CategorieRepository;
use App\Repository\LivreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(LivreRepository $livreRepo, CategorieRepository $catRepo): Response
    {
        return $this->render('home/index.html.twig', [
            'livres' => $livreRepo->findBy([], ['titre' => 'ASC'], 4),
            'categories' => $catRepo->findAll(),
        ]);
    }

    #[Route('/livres', name: 'app_livres')]
    public function livres(Request $request, LivreRepository $livreRepo, CategorieRepository $catRepo): Response
    {
        $motCle = $request->query->get('q');
        $categorieId = $request->query->get('categorie');
        $dispo = $request->query->getBoolean('dispo');

        $livres = $livreRepo->rechercher($motCle, $categorieId ? (int) $categorieId : null, $dispo);

        return $this->render('home/livres.html.twig', [
            'livres' => $livres,
            'categories' => $catRepo->findAll(),
            'motCle' => $motCle,
            'categorieId' => $categorieId,
            'dispo' => $dispo,
        ]);
    }

    #[Route('/livres/{id}', name: 'app_livre_detail', requirements: ['id' => '\d+'])]
    public function detail(int $id, LivreRepository $livreRepo): Response
    {
        $livre = $livreRepo->find($id);
        if (!$livre) {
            throw $this->createNotFoundException('Livre introuvable');
        }

        return $this->render('home/detail.html.twig', ['livre' => $livre]);
    }

    #[Route('/categories', name: 'app_categories')]
    public function categories(CategorieRepository $catRepo): Response
    {
        return $this->render('home/categories.html.twig', [
            'categories' => $catRepo->findAll(),
        ]);
    }
}
