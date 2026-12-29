<?php
// Fichier appartenant au tp précédent
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainController extends AbstractController
{
    #[Route('/bonjour/{nom}', name: 'bonjour', defaults: ['nom' => 'Inconnu'], methods: ['GET'])]
    public function indexbis(string $nom): Response
    {
        return $this->render('main/bonjour.html.twig', ['nom' => $nom]);
    }

    // Cette ancienne route du TP reste fonctionnelle et utilise désormais le layout Twig.
    public function indexter(int $nombre): Response
    {
        return $this->render('main/calcul.html.twig', ['nombre' => $nombre]);
    }
}
