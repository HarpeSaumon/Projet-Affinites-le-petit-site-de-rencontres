<?php
namespace App\Controller;

use App\Repository\ProfilRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SessionController extends AbstractController
{
    #[Route('/demo/connexion', name: 'demo_connexion', methods: ['GET'])]
    public function connexion(ProfilRepository $repos): Response
    {
        $profils = $repos->findBy(['actif' => true],['pseudo' => 'ASC']);
        return $this->render('demo/connexion.html.twig', ['profils' => $profils]);
    }
    #[Route('/demo/connexion/{id<\d+>}', name: 'demo_choisir', methods: ['POST'])]
    public function choisir(): Response
    {

    }

    #[Route('/demo/deconnexion', name: 'demo_deconnexion', methods: ['POST'])]
    public function deconnexion(): Response
    {
        // retirer le profil de la session
    }
}