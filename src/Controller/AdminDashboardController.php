<?php

namespace App\Controller;

use App\Entity\Livre;
use App\Entity\Auteur;
use App\Entity\Editeur;
use App\Entity\Categorie;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminDashboardController extends AbstractDashboardController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/admin', name: 'admin')]
    public function index(): Response
    {
         $livresCount = $this->entityManager->getRepository(Livre::class)->count([]);
         $auteursCount = $this->entityManager->getRepository(Auteur::class)->count([]);
         $editeursCount = $this->entityManager->getRepository(Editeur::class)->count([]);
         $categoriesCount = $this->entityManager->getRepository(Categorie::class)->count([]);
         $utilisateursCount = $this->entityManager->getRepository(User::class)->count([]);

        return $this->render('admin/index.html.twig', [
            'livres_count' => $livresCount,
            'auteurs_count' => $auteursCount,
            'editeurs_count' => $editeursCount,
            'categories_count' => $categoriesCount,
            'utilisateurs_count' => $utilisateursCount,
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Médiathèque');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');
        
        yield MenuItem::section('Gestion');
        
        yield MenuItem::linkToCrud('Livres', 'fa fa-book', Livre::class);
        yield MenuItem::linkToCrud('Auteurs', 'fa fa-user', Auteur::class);
        yield MenuItem::linkToCrud('Éditeurs', 'fa fa-building', Editeur::class);
        yield MenuItem::linkToCrud('Catégories', 'fa fa-tags', Categorie::class);
        
        yield MenuItem::section('Administration');
        yield MenuItem::linkToCrud('Utilisateurs', 'fa fa-users', User::class);
    }
}