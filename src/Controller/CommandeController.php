<?php

namespace App\Controller;

use App\Entity\Commande;
use App\Entity\LigneCommande;
use App\Repository\LivreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/commande')]
class CommandeController extends AbstractController
{
    #[Route('/confirmation', name: 'app_commande_confirmation')]
    public function confirmation(
        SessionInterface $session,
        LivreRepository $livreRepository,
        EntityManagerInterface $em
    ): Response {
        // Vérifier si l'utilisateur est connecté
        $user = $this->getUser();
        if (!$user) {
            
            return $this->redirectToRoute('app_login');
        }

        // Récupérer le panier
        $panier = $session->get('panier', []);
        
        if (empty($panier)) {
            $this->addFlash('error', 'Votre panier est vide');
            return $this->redirectToRoute('app_panier');
        }

        // Créer la commande
        $commande = new Commande();
        $commande->setUser($user);
        $commande->setDateCommande(new \DateTime());
        $commande->setStatut('en_attente');
        
        $total = 0;

        // Créer les lignes de commande
        foreach ($panier as $id => $quantite) {
            $livre = $livreRepository->find($id);
            
            if ($livre) {
                $ligneCommande = new LigneCommande();
                $ligneCommande->setLivre($livre);
                $ligneCommande->setQuantite($quantite);
                $ligneCommande->setPrixUnitaire($livre->getPrixUnitaire());
                $ligneCommande->setCommande($commande);
                
                $em->persist($ligneCommande);
                
                $total += $livre->getPrixUnitaire() * $quantite;
            }
        }

        $commande->setTotal($total);
        
        // Sauvegarder la commande
        $em->persist($commande);
        $em->flush();

        // Vider le panier
        $session->remove('panier');

        // Rediriger vers la page de confirmation
        return $this->redirectToRoute('app_commande_show', ['id' => $commande->getId()]);
    }

    #[Route('/{id}', name: 'app_commande_show', requirements: ['id' => '\d+'])]
    public function show(Commande $commande): Response
    {
        // Vérifier que la commande appartient à l'utilisateur connecté
        if ($commande->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas accéder à cette commande');
        }

        return $this->render('commande/show.html.twig', [
            'commande' => $commande,
        ]);
    }

    #[Route('/mes-commandes', name: 'app_commande_list')]
    public function list(): Response
    {
        $user = $this->getUser();
        
        if (!$user) {
            
            return $this->redirectToRoute('app_login');
        }

        $commandes = $user->getCommandes();

        return $this->render('commande/list.html.twig', [
            'commandes' => $commandes,
        ]);
    }
}