<?php
// Fichier appartenant au tp précédent
namespace App\Controller;

use App\Service\TuteurProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SujetController extends AbstractController
{
    #[Route('/sujets', name: 'sujet_index', methods: ['GET'])]
    public function index(Request $request, TuteurProvider $provider): Response
    {
        $tuteurs = $provider->findAll();
        $sujets = [];
        $entreprises = [];

        // On transforme les étudiants imbriqués dans les tuteurs en une liste plate de sujets.
        foreach ($tuteurs as $tuteur) {
            $entreprises[] = $tuteur['entreprise'];
            foreach ($tuteur['etudiants'] as $etudiant) {
                $sujets[] = [
                    'sujet' => $etudiant['sujet'],
                    'etudiant' => $etudiant['prenom'] . ' ' . $etudiant['nom'],
                    'tuteur' => $tuteur['prenom'] . ' ' . $tuteur['nom'],
                    'entreprise' => $tuteur['entreprise'],
                    'tuteur_id' => $tuteur['id'],
                ];
            }
        }

        $entreprises = array_values(array_unique($entreprises));
        sort($entreprises, SORT_NATURAL | SORT_FLAG_CASE);
        $filtreEntreprise = $request->query->get('entreprise', '');
        if (!is_string($filtreEntreprise) || !in_array($filtreEntreprise, $entreprises, true)) {
            $filtreEntreprise = '';
        }
        if ($filtreEntreprise !== '') {
            $sujets = array_values(array_filter(
                $sujets,
                static fn (array $sujet): bool => $sujet['entreprise'] === $filtreEntreprise
            ));
        }

        return $this->render('sujet/index.html.twig', [
            'sujets' => $sujets,
            'entreprises' => $entreprises,
            'filtreEntreprise' => $filtreEntreprise,
        ]);
    }
}
