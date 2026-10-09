<?php
// src/Controller/MainController.php
namespace App\Controller;
use Symfony\Component\HttpFoundation\Request; 
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
class MainController
{
    #[Route('/maincontroller')]
    public function index(): Response
    {
        return new Response(
        '<html><body>Votre première page</body></html>'
        );
}
    #[Route('/bonjour/{nom}',  defaults: ['nom' =>'Inconnu'], requirements:
        ['nom' => '[A-Za-z]+'], methods : [ 'GET' ])]
    public function indexbis($nom): Response{
        return new Response(
            '<html><body>Bonjour ' . $nom . '</body></html>'
        );
    }

    public function indexter($nombre): Response{
        return new Response(
            '<html><body>Calcul: ' . $nombre . '</body></html>'
        );
    }
}