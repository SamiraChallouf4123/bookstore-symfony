<?php

namespace App\Controller;

use App\Repository\LivreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/panier')]
class PanierController extends AbstractController
{
    #[Route('/', name: 'app_panier')]
    public function index(SessionInterface $session, LivreRepository $livreRepository): Response
    {
        $panier = $session->get('panier', []);
        $items = [];
        $total = 0;

        foreach ($panier as $id => $quantite) {
            $livre = $livreRepository->find($id);
            if ($livre) {
                $items[] = [
                    'livre' => $livre,
                    'quantite' => $quantite
                ];
                $total += $livre->getPrixUnitaire() * $quantite;
            }
        }

        return $this->render('panier/index.html.twig', [
            'items' => $items,
            'total' => $total
        ]);
    }

    #[Route('/add/{id}', name: 'app_panier_add')]
    public function add(int $id, LivreRepository $livreRepository, SessionInterface $session): Response
    {
        $livre = $livreRepository->find($id);
        
        if (!$livre) {
            $this->addFlash('error', 'Livre introuvable');
            return $this->redirectToRoute('app_acceuil');
        }
        
        // Récupérer le panier actuel
        $panier = $session->get('panier', []);
        
        // Ajouter ou incrémenter la quantité
        if (isset($panier[$id])) {
            $panier[$id]++;
        } else {
            $panier[$id] = 1;
        }
        
        // Sauvegarder dans la session
        $session->set('panier', $panier);
        
        
        
        return $this->redirectToRoute('app_acceuil');
    }

    #[Route('/update-quantity/{id}/{action}', name: 'app_panier_update_quantity')]
    public function updateQuantity(int $id, string $action, SessionInterface $session): Response
    {
        $panier = $session->get('panier', []);

        if (isset($panier[$id])) {
            if ($action === 'increment') {
                $panier[$id]++;
            } elseif ($action === 'decrement') {
                $panier[$id]--;
                if ($panier[$id] <= 0) {
                    unset($panier[$id]);
                }
            }
        }

        $session->set('panier', $panier);
        
        return $this->redirectToRoute('app_panier');
    }

    #[Route('/remove/{id}', name: 'app_panier_remove')]
    public function remove(int $id, SessionInterface $session): Response
    {
        $panier = $session->get('panier', []);

        if (isset($panier[$id])) {
            unset($panier[$id]);
        }

        $session->set('panier', $panier);
        
        return $this->redirectToRoute('app_panier');
    }

    #[Route('/clear', name: 'app_panier_clear')]
    public function clear(SessionInterface $session): Response
    {
        $session->remove('panier');
        $this->addFlash('success', 'Panier vidé avec succès');
        
        return $this->redirectToRoute('app_panier');
    }

    #[Route('/checkout', name: 'app_panier_checkout')]
    public function checkout(): Response
    {
        // Rediriger vers la confirmation de commande
        return $this->redirectToRoute('app_commande_confirmation');
    }
}