<?php
// src/Controller/MainController.php
namespace App\Controller;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
class MainController
{
    #[Route('/index')]
    public function index(): Response
    {
        return new Response(
        '<html><body>Votre première page</body></html>'
        );
    }
}