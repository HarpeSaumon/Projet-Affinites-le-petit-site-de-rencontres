<?php 
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ProfilRepository;
use App\Repository\CoeurRepository;

class StatistiqueController extends AbstractController
{
    // Rassemble les compteurs et les classements pour la page de statistiques.
    #[Route('/statistiques', name: 'stats_index', methods: ['GET'])]
    public function index(ProfilRepository $profilRepo, CoeurRepository $coeurRepo): Response
    {
        $nombreProfilsActifs = $profilRepo->count(['actif' => true]);
        $nombreCoeurs = $coeurRepo->count([]);
        $parVille = $profilRepo->compterParVille();
        $plusAimes = $coeurRepo->lesPlusAimes();

        return $this->render('statistique/index.html.twig', [
            'nombreProfilsActifs' => $nombreProfilsActifs,
            'nombreCoeurs' => $nombreCoeurs,
            'parVille' => $parVille,
            'plusAimes' => $plusAimes,
        ]);
    }
}
