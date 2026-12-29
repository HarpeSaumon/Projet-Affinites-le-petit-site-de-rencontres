<?php
// Fichier appartenant au tp précédent
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FormController extends AbstractController
{
    public const CIVILITES = ['M' => 'M.', 'Mme' => 'Mme'];
    public const SECTEURS = [
        'banque/assurance' => 'Banque / Assurance',
        'industrie' => 'Industrie',
        'sante' => 'Santé',
        'services numeriques' => 'Services numériques',
        'administration' => 'Administration',
    ];
    public const COMPETENCES = [
        'web' => 'Développement web',
        'java' => 'Java',
        'devops' => 'DevOps',
        'cyber' => 'Cybersécurité',
        'data' => 'Data / IA',
    ];
    public const LANGUES = [
        'fr' => 'Français', 'en' => 'Anglais', 'es' => 'Espagnol',
        'de' => 'Allemand', 'br' => 'Breton',
    ];

    #[Route('/tuteur/nouveau', name: 'tuteur_nouveau', methods: ['GET'])]
    public function nouveau(): Response
    {
        return $this->renderFormulaire();
    }

    #[Route('/tuteur/enregistrer', name: 'tuteur_enregistrer', methods: ['POST'])]
    public function enregistrer(Request $request): Response
    {
        $valeurs = [
            'nom' => $this->chaine($request->request->get('nom', '')),
            'prenom' => $this->chaine($request->request->get('prenom', '')),
            'email' => $this->chaine($request->request->get('email', '')),
            'civilite' => $this->chaine($request->request->get('civilite', '')),
            'secteur' => $this->chaine($request->request->get('secteur', '')),
            'competences' => $this->tableau($request->request->get('competences', [])),
            'langues' => $this->tableau($request->request->get('langues', [])),
            'nb_stagiaires' => $this->chaine($request->request->get('nb_stagiaires', '')),
            'date_debut_stagiaire' => $this->chaine($request->request->get('date_debut_stagiaire', '')),
            'commentaire' => $this->chaine($request->request->get('commentaire', '')),
        ];

        $valeurs['nom'] = trim($valeurs['nom']);
        $valeurs['prenom'] = trim($valeurs['prenom']);
        $valeurs['email'] = trim($valeurs['email']);
        $erreurs = [];

        if ($valeurs['nom'] === '') {
            $erreurs[] = 'Le nom est obligatoire.';
        }
        if ($valeurs['prenom'] === '') {
            $erreurs[] = 'Le prénom est obligatoire.';
        }
        if (filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) === false) {
            $erreurs[] = 'L’adresse email n’est pas valide.';
        }
        if (!array_key_exists($valeurs['civilite'], self::CIVILITES)) {
            $erreurs[] = 'La civilité sélectionnée n’est pas autorisée.';
        }
        if (!array_key_exists($valeurs['secteur'], self::SECTEURS)) {
            $erreurs[] = 'Le secteur d’activité sélectionné n’est pas autorisé.';
        }
        if ($valeurs['competences'] === []) {
            $erreurs[] = 'Cochez au moins une compétence.';
        }
        foreach ($valeurs['competences'] as $competence) {
            if (!is_string($competence) || !array_key_exists($competence, self::COMPETENCES)) {
                $erreurs[] = 'Une compétence reçue n’est pas autorisée.';
                break;
            }
        }
        foreach ($valeurs['langues'] as $langue) {
            if (!is_string($langue) || !array_key_exists($langue, self::LANGUES)) {
                $erreurs[] = 'Une langue reçue n’est pas autorisée.';
                break;
            }
        }

        $nbStagiaires = filter_var($valeurs['nb_stagiaires'], FILTER_VALIDATE_INT);
        if ($nbStagiaires === false || $nbStagiaires < 1 || $nbStagiaires > 5) {
            $erreurs[] = 'Le nombre de stagiaires doit être un entier compris entre 1 et 5.';
        }
        $date = $valeurs['date_debut_stagiaire'];
        if ($date !== '') {
            $dateValide = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
            if (!$dateValide || $dateValide->format('Y-m-d') !== $date) {
                $erreurs[] = 'La date de disponibilité n’est pas valide.';
            }
        }

        if ($erreurs !== []) {
            return $this->renderFormulaire($valeurs, $erreurs, Response::HTTP_BAD_REQUEST);
        }

        $this->addFlash('success', sprintf(
            'Le tuteur %s %s a bien été enregistré.',
            $valeurs['prenom'],
            $valeurs['nom']
        ));

        return $this->redirectToRoute('tuteur_index');
    }

    private function renderFormulaire(array $valeurs = [], array $erreurs = [], int $status = Response::HTTP_OK): Response
    {
        return $this->render('form/nouveau.html.twig', [
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
            'civilites' => self::CIVILITES,
            'secteurs' => self::SECTEURS,
            'competences' => self::COMPETENCES,
            'langues' => self::LANGUES,
        ], new Response('', $status));
    }

    private function chaine(mixed $valeur): string
    {
        return is_string($valeur) ? $valeur : '';
    }

    private function tableau(mixed $valeur): array
    {
        return is_array($valeur) ? array_values($valeur) : [];
    }
}
