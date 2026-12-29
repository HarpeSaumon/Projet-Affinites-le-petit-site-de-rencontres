<?php 
namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Profil;
use App\Repository\CoeurRepository;
use App\Repository\BlocageRepository;
use App\Repository\ProfilRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CoeurController extends AbstractController
{
    // Envoie un cœur après vérification du profil, du jeton et des doublons.
    #[Route('/profils/{id<\d+>}/coeur', name: 'coeur_envoyer', methods: ['POST'])]
    public function envoyer(int $id, Request $request, EntityManagerInterface $em, ProfilRepository $repo, CoeurRepository $coeurRepo, BlocageRepository $blocageRepo): Response
    {
        if (!$this->isCsrfTokenValid('coeur_envoyer_' . $id, $request->request->getString('_token'))) {
           
        throw $this->createAccessDeniedException('Jeton CSRF invalide');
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
            $this->addFlash('success', "Vous ne pouvez pas envoyer un cœur à vous-même.");

            return $this->redirectToRoute('profil_show', ['id' => $cible->getId()]);
        }

        // Un blocage dans l'un ou l'autre sens empêche tout nouvel envoi.
        if ($blocageRepo->findOneBy(['bloqueur' => $cible, 'bloque' => $moi]) || $blocageRepo->findOneBy(['bloqueur' => $moi, 'bloque' => $cible])) {
            throw $this->createAccessDeniedException('Impossible d’envoyer un cœur à ce profil.');
        }

        if ($coeurRepo->findOneBy(['emetteur' => $moi, 'destinataire' => $cible])) {
            $this->addFlash('success', "Vous avez déjà envoyé un cœur à ce profil.");

            return $this->redirectToRoute('profil_show', ['id' => $cible->getId()]);
        }

        $coeur = (new \App\Entity\Coeur())
            ->setEmetteur($moi)
            ->setDestinataire($cible);

        // Enregistre le cœur, puis cherche si le cœur inverse existe.
        $em->persist($coeur);
        $em->flush();

        if ($coeurRepo->findOneBy(['emetteur' => $cible, 'destinataire' => $moi])) {
            $this->addFlash('success', "C'est un match avec {$cible->getPseudo()} !");
        } else {
            $this->addFlash('success', "Cœur envoyé.");
        }

        return $this->redirectToRoute('profil_show', ['id' => $cible->getId()]);
    }

    // Affiche les cœurs envoyés, reçus et les matchs du profil courant.
    #[Route('/mes-coeurs', name: 'coeur_mes_coeurs', methods: ['GET'])]
    public function mesCoeurs(Request $request, ProfilRepository $repo, CoeurRepository $coeurRepo): Response
    {
        if (!$this->profilCourant($request, $repo)) {
            $this->addFlash('success', "Choisissez d'abord un profil.");

            return $this->redirectToRoute('demo_connexion');
        }else{
            $moi = $this->profilCourant($request, $repo);
            $coeursEnvoyes = $coeurRepo->findBy(['emetteur' => $moi], ['dateEnvoi' => 'DESC']);
            $coeursRecus = $coeurRepo->findBy(['destinataire' => $moi], ['dateEnvoi' => 'DESC']);
            $matchs = $coeurRepo->findMatchs($moi);
            return $this->render('coeur/mes_coeurs.html.twig', [
                'envoyes' => $coeursEnvoyes,
                'recus' => $coeursRecus,
                'matchs' => $matchs,
            ]);
        }
    }

    // Seul le profil qui a envoyé le cœur peut le retirer.
    #[Route('/coeurs/{id<\d+>}/retirer', name: 'coeur_retirer', methods: ['POST'])]
    public function retirer(int $id, Request $request, EntityManagerInterface $em, ProfilRepository $repo, CoeurRepository $coeurRepo): Response
    {
        if (!$this->isCsrfTokenValid('coeur_retirer_' . $id, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide');
        }

        $moi = $this->profilCourant($request, $repo);
        if (!$moi) {
            $this->addFlash('success', "Choisissez d'abord un profil.");

            return $this->redirectToRoute('demo_connexion');
        }

        $coeur = $coeurRepo->find($id);

        if (!$coeur || !$coeur->getEmetteur() || !$coeur->getDestinataire()) {
            throw $this->createNotFoundException('Cœur introuvable.');
        }

        if ($coeur->getEmetteur()->getId() !== $moi->getId()) {
            throw $this->createAccessDeniedException('Vous n\'avez pas de cœurs à retirer pour ce profil.');
        }
        $em->remove($coeur);
        $em->flush();
        $this->addFlash('success', "Cœur retiré.");
        return $this->redirectToRoute('coeur_mes_coeurs');
    }

    // Recharge le profil stocké en session et vérifie qu'il est actif.
    private function profilCourant(Request $request, ProfilRepository $repo): ?Profil
    {
        $id = $request->getSession()->get('profil_id');
        $profil = $id ? $repo->find($id) : null;

        return ($profil && $profil->isActif()) ? $profil : null;
    }
}
