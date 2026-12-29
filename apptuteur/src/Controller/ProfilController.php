<?php

namespace App\Controller;

use App\Entity\Profil;
use App\Entity\Blocage;
use App\Repository\BlocageRepository;
use App\Repository\ProfilRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\CoeurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProfilController extends AbstractController
{
    // Liste les profils actifs selon les critères de recherche.
    #[Route('/profils', name: 'profil_index', methods: ['GET'])]
    public function index(Request $request, ProfilRepository $repo): Response
    {
        $criteres = [
            'ville' => trim($request->query->getString('ville')),
            'pseudo' => trim($request->query->getString('pseudo')),
        ];

        return $this->render('profil/index.html.twig', [
            'profils' => $repo->rechercher($criteres['ville'], $criteres['pseudo']),
            'criteres' => $criteres,
        ]);
    }

    // Affiche le formulaire puis enregistre un nouveau profil valide.
    #[Route('/profils/nouveau', name: 'profil_nouveau', methods: ['GET', 'POST'])]
    public function nouveau(Request $request, ProfilRepository $repo, EntityManagerInterface $em): Response
    {
        $valeurs = [];
        $erreurs = [];

        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('profil_nouveau', $request->request->getString('_token'))) {
                throw $this->createAccessDeniedException('Jeton CSRF invalide');
            }

            $valeurs = $this->recupererValeurs($request);
            [$dateNaissance, $erreurs] = $this->valider($valeurs, $repo);

            if ($erreurs === []) {
                $profil = (new Profil())
                    ->setPseudo($valeurs['pseudo'])
                    ->setDateNaissance($dateNaissance)
                    ->setVille($valeurs['ville'])
                    ->setDescription($valeurs['description']);

                $em->persist($profil);
                $em->flush();

                $this->addFlash('success', 'Le profil a été créé.');

                return $this->redirectToRoute('profil_show', ['id' => $profil->getId()]);
            }
        }

        return $this->renderFormulaire('Nouveau profil', $valeurs, $erreurs, 'profil_nouveau', [], 'profil_nouveau');
    }

    // Affiche une fiche et l'état des cœurs entre les deux profils.
    #[Route('/profils/{id<\d+>}', name: 'profil_show', methods: ['GET'])]
    public function show(int $id, ProfilRepository $repo, Request $request, CoeurRepository $coeurRepo, BlocageRepository $blocageRepo): Response
    {
        $profil = $repo->find($id);
        

        if (!$profil instanceof Profil) {
            throw $this->createNotFoundException('Profil introuvable.');
        }

        $moi = $this->profilCourant($request, $repo);
        // Les deux sens sont vérifiés avant de proposer l'envoi d'un cœur.
        $bloqueParMoi = $moi && $blocageRepo->findOneBy(['bloqueur' => $moi, 'bloque' => $profil]) !== null;
        $envoiBloque = $moi && ($bloqueParMoi || $blocageRepo->findOneBy(['bloqueur' => $profil, 'bloque' => $moi]) !== null);

        $envoye = false;
        $recu = false;
        $match = false;
        if ($moi) {
            $envoye = $coeurRepo->findOneBy(['emetteur' => $moi, 'destinataire' => $profil]) !== null;
            $recu = $coeurRepo->findOneBy(['emetteur' => $profil, 'destinataire' => $moi]) !== null;
            $match = $coeurRepo->findOneBy(['emetteur' => $moi, 'destinataire' => $profil]) !== null
                && $coeurRepo->findOneBy(['emetteur' => $profil, 'destinataire' => $moi]) !== null;
        }

        return $this->render('profil/show.html.twig', [
            'profil' => $profil,
            'moi' => $moi,
            'envoye' => $envoye,
            'recu' => $recu,
            'match' => $match,
            'bloqueParMoi' => $bloqueParMoi,
            'envoiBloque' => $envoiBloque,
        ]);
    }

    // Autorise la modification uniquement pour le profil sélectionné.
    #[Route('/profils/{id<\d+>}/modifier', name: 'profil_modifier', methods: ['GET', 'POST'])]
    public function modifier(int $id, Request $request, ProfilRepository $repo, EntityManagerInterface $em): Response
    {
        $profil = $repo->find($id);

        if (!$profil instanceof Profil) {
            throw $this->createNotFoundException('Profil introuvable.');
        }

        $moi = $this->profilCourant($request, $repo);
        if (!$moi || $moi->getId() !== $profil->getId()) {
            throw $this->createAccessDeniedException('Vous pouvez uniquement modifier votre propre profil.');
        }

        $tokenId = 'profil_modifier_' . $id;

        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid($tokenId, $request->request->getString('_token'))) {
                throw $this->createAccessDeniedException('Jeton CSRF invalide');
            }

            $valeurs = $this->recupererValeurs($request);
            [$dateNaissance, $erreurs] = $this->valider($valeurs, $repo, $profil);

            if ($erreurs === []) {
                $profil
                    ->setPseudo($valeurs['pseudo'])
                    ->setDateNaissance($dateNaissance)
                    ->setVille($valeurs['ville'])
                    ->setDescription($valeurs['description']);

                $em->flush();

                $this->addFlash('success', 'Le profil a été modifié.');

                return $this->redirectToRoute('profil_show', ['id' => $profil->getId()]);
            }
        } else {
            $valeurs = [
                'pseudo' => $profil->getPseudo(),
                'dateNaissance' => $profil->getDateNaissance()?->format('Y-m-d'),
                'ville' => $profil->getVille(),
                'description' => $profil->getDescription(),
            ];
            $erreurs = [];
        }

        return $this->renderFormulaire('Modifier le profil', $valeurs, $erreurs, 'profil_modifier', ['id' => $id], $tokenId);
    }

    // Recherche des profils actifs selon la ville et les âges demandés.
    #[Route('/decouvrir', name: 'profil_decouvrir', methods: ['GET'])]
    public function decouvrir(Request $request, ProfilRepository $repo, CoeurRepository $coeurRepo, BlocageRepository $blocageRepo): Response
    {
        if (!$this->profilCourant($request, $repo)) {
            $this->addFlash('success', "Choisissez d'abord un profil.");

            return $this->redirectToRoute('demo_connexion');
        }else{
            $moi = $this->profilCourant($request, $repo);
            $criteres = [
                'ville' => trim($request->query->getString('ville')),
                'ageMin' => trim($request->query->getString('ageMin')),
                'ageMax' => trim($request->query->getString('ageMax')),
            ];

            if (ctype_digit($criteres['ageMin'])) {
                $ageMin = (int)$criteres['ageMin'];
            }else {
                $ageMin = null;
            }

            if (ctype_digit($criteres['ageMax'])) {
                $ageMax = (int)$criteres['ageMax'];
            }else {
                $ageMax = null;
            }

            $profils = [];
            if ($ageMin !== null && $ageMax !== null && $ageMin > $ageMax) {
                $this->addFlash('success', "L'âge minimum ne peut pas être supérieur à l'âge maximum.");
            }else{
                // Exclut son propre profil et les destinataires des cœurs déjà envoyés.
                $exclus = [$moi->getId()];
                foreach ($coeurRepo->findBy(['emetteur' => $moi]) as $coeur) {
                    $exclus[] = $coeur->getDestinataire()->getId();
                }
                // Cache les profils bloqués ainsi que ceux qui m'ont bloqué.
                foreach ($blocageRepo->findBy(['bloqueur' => $moi]) as $blocage) {
                    $exclus[] = $blocage->getBloque()->getId();
                }
                foreach ($blocageRepo->findBy(['bloque' => $moi]) as $blocage) {
                    $exclus[] = $blocage->getBloqueur()->getId();
                }
                $profils = $repo->decouvrir($exclus, $criteres['ville'], $ageMin, $ageMax);
            }

            return $this->render('profil/decouvrir.html.twig', [
                'criteres' => $criteres,
                'profils' => $profils,
            ]);
        }
    }

    // Bloquer est une action POST protégée par un jeton propre au profil ciblé.
    #[Route('/profils/{id<\d+>}/bloquer', name: 'profil_bloquer', methods: ['POST'])]
    public function bloquer(int $id, Request $request, ProfilRepository $repo, BlocageRepository $blocageRepo, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('profil_bloquer_' . $id, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }
        $moi = $this->profilCourant($request, $repo);
        if (!$moi) {
            $this->addFlash('success', "Choisissez d'abord un profil.");
            return $this->redirectToRoute('demo_connexion');
        }
        $cible = $repo->find($id);
        if (!$cible || !$cible->isActif()) {
            throw $this->createNotFoundException('Profil introuvable.');
        }
        if ($moi->getId() === $cible->getId()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas vous bloquer vous-même.');
        }
        if (!$blocageRepo->findOneBy(['bloqueur' => $moi, 'bloque' => $cible])) {
            $blocage = (new Blocage())->setBloqueur($moi)->setBloque($cible);
            $em->persist($blocage);
            $em->flush();
        }
        $this->addFlash('success', 'Profil bloqué.');
        return $this->redirectToRoute('profil_show', ['id' => $id]);
    }

    /** @return array{pseudo: string, dateNaissance: string, ville: string, description: string} */
    // Récupère les champs du formulaire en retirant les espaces autour.
    private function recupererValeurs(Request $request): array
    {
        return [
            'pseudo' => trim($request->request->getString('pseudo')),
            'dateNaissance' => trim($request->request->getString('dateNaissance')),
            'ville' => trim($request->request->getString('ville')),
            'description' => trim($request->request->getString('description')),
        ];
    }

    /** @return array{0: ?\DateTimeImmutable, 1: list<string>} */
    // Vérifie les champs, la majorité et la disponibilité du pseudo.
    private function valider(array $valeurs, ProfilRepository $repo, ?Profil $profilEnCours = null): array
    {
        $erreurs = [];
        $dateNaissance = null;

        if ($valeurs['pseudo'] === '') {
            $erreurs[] = 'Le pseudo est obligatoire.';
        } elseif (strlen($valeurs['pseudo']) > 50) {
            $erreurs[] = 'Le pseudo ne peut pas dépasser 50 caractères.';
        }

        if ($valeurs['ville'] === '') {
            $erreurs[] = 'La ville est obligatoire.';
        } elseif (strlen($valeurs['ville']) > 100) {
            $erreurs[] = 'La ville ne peut pas dépasser 100 caractères.';
        }

        if ($valeurs['description'] === '') {
            $erreurs[] = 'La présentation est obligatoire.';
        }

        $dateNaissance = \DateTimeImmutable::createFromFormat('!Y-m-d', $valeurs['dateNaissance']);
        $erreursDate = \DateTimeImmutable::getLastErrors();
        if (
            !$dateNaissance
            || ($erreursDate !== false && ($erreursDate['warning_count'] > 0 || $erreursDate['error_count'] > 0))
            || $dateNaissance->format('Y-m-d') !== $valeurs['dateNaissance']
        ) {
            $erreurs[] = 'La date de naissance est invalide.';
            $dateNaissance = null;
        } elseif ($dateNaissance > new \DateTimeImmutable('today')) {
            $erreurs[] = 'La date de naissance ne peut pas être dans le futur.';
        } elseif ($dateNaissance > (new \DateTimeImmutable('today'))->modify('-18 years')) {
            $erreurs[] = 'Le profil doit être majeur.';
        }

        if ($valeurs['pseudo'] !== '') {
            $profilAvecCePseudo = $repo->findOneBy(['pseudo' => $valeurs['pseudo']]);
            if ($profilAvecCePseudo instanceof Profil && $profilAvecCePseudo !== $profilEnCours) {
                $erreurs[] = 'Ce pseudo est déjà utilisé.';
            }
        }

        return [$dateNaissance, $erreurs];
    }

    private function renderFormulaire(string $titre, array $valeurs, array $erreurs, string $action, array $parametres, string $tokenId): Response
    {
        return $this->render('profil/formulaire.html.twig', [
            'titre' => $titre,
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
            'action' => $action,
            'parametres' => $parametres,
            'token_id' => $tokenId,
        ]);
    }

    private function profilCourant(Request $request, ProfilRepository $repo): ?Profil
    {
        $id = $request->getSession()->get('profil_id');
        $profil = $id ? $repo->find($id) : null;
        return ($profil && $profil->isActif()) ? $profil : null;
    }
}
