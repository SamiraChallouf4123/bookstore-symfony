<?php

namespace App\Controller;

use App\Repository\CategorieRepository;
use App\Repository\EditeurRepository;
use App\Repository\LivreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

final class AcceuilController extends AbstractController
{
    #[Route('/', name: 'app_acceuil')]
    public function index(
        CategorieRepository $categorieRepository,
        EditeurRepository $editeurRepository,
        LivreRepository $livreRepository,
        SessionInterface $session
    ): Response {
        // Compter les articles dans le panier
        $panier = $session->get('panier', []);
        $cartCount = array_sum($panier); // Somme de toutes les quantités

        // Récupération des données depuis la base
        $categories = $categorieRepository->findAll();
        $editeurs = $editeurRepository->findAll();
        $livres = $livreRepository->findBy([], ['id' => 'DESC'], 8); // 8 derniers livres

        return $this->render('acceuil/index.html.twig', [
            'categories' => $categories,
            'editeurs' => $editeurs,
            'livres' => $livres,
            'cartCount' => $cartCount
        ]);
    }
}