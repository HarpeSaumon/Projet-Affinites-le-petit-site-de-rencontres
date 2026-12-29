<?php
// Fichier appartenant au tp précédent
namespace App\Controller;

use App\Service\TuteurProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TuteurController extends AbstractController
{
    #[Route('/tuteurs', name: 'tuteur_index', methods: ['GET'])]
    public function index(Request $request, TuteurProvider $provider): Response
    {
        $tuteurs = $provider->findAll();
        $sort = $request->query->get('sort', 'nom');
        $dir = $request->query->get('dir', 'asc');

        // Une liste blanche évite d'utiliser une clé arbitraire venue de l'URL.
        $sortsAutorises = ['nom', 'entreprise', 'etudiants'];
        if (!is_string($sort) || !in_array($sort, $sortsAutorises, true)) {
            $sort = 'nom';
        }
        if (!is_string($dir) || !in_array($dir, ['asc', 'desc'], true)) {
            $dir = 'asc';
        }

        // La colonne étudiants est calculée à partir de la taille de son tableau.
        usort($tuteurs, static function (array $a, array $b) use ($sort, $dir): int {
            $valeurA = $sort === 'etudiants' ? count($a['etudiants']) : $a[$sort];
            $valeurB = $sort === 'etudiants' ? count($b['etudiants']) : $b[$sort];
            $comparaison = strnatcasecmp((string) $valeurA, (string) $valeurB);

            return $dir === 'asc' ? $comparaison : -$comparaison;
        });

        $vue = $request->query->get('vue', 'liste');
        if (!is_string($vue) || !in_array($vue, ['liste', 'cartes'], true)) {
            $vue = 'liste';
        }

        return $this->render('tuteur/index.html.twig', [
            'tuteurs' => $tuteurs,
            'sort' => $sort,
            'dir' => $dir,
            'vue' => $vue,
            'competences' => FormController::COMPETENCES,
        ]);
    }

    #[Route('/tuteurs/{id<\d+>}', name: 'tuteur_show', methods: ['GET'])]
    public function show(int $id, TuteurProvider $provider): Response
    {
        $tuteur = $provider->find($id);
        if ($tuteur === null) {
            throw $this->createNotFoundException('Tuteur introuvable');
        }

        return $this->render('tuteur/show.html.twig', [
            'tuteur' => $tuteur,
            'competences' => FormController::COMPETENCES,
        ]);
    }
}
