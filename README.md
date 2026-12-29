# Affinités — lancement du projet

Le projet Symfony se trouve dans `apptuteur/`. Les fichiers Docker sont à la racine de ce dépôt, dans le dossier `ressources`.

## Démarrage

Depuis la racine du dépôt, avec Docker Desktop démarré :

```bash
docker compose up -d --build
docker compose exec app bash
cd /var/www/apptuteur
composer install
```

Créer `apptuteur/.env.local` avec la connexion à la base de l'environnement Docker fourni :

```dotenv
DATABASE_URL="mysql://user:password@db:3306/symfony_db?charset=utf8mb4"
```

Puis, dans le conteneur PHP :

```bash
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console app:charger-profils
php bin/console doctrine:schema:validate
php bin/console debug:router
```

L'application est accessible sur http://localhost:8000/profils et phpMyAdmin sur http://localhost:8081. La base est `symfony_db`, l'utilisateur `user` et le mot de passe `password` dans cet environnement local.

Pour arrêter les conteneurs sans supprimer la base, sortir du shell avec `exit` puis exécuter `docker compose down` à la racine, sans l'option `-v`.

## Fonctionnalités et choix

- Les profils sont enregistrés en base avec Doctrine ; leur âge est calculé à partir de leur date de naissance.
- La connexion est simulée : on choisit un profil actif et son identifiant est conservé en session. Il ne s'agit pas d'une authentification : toute personne ayant accès à l'application peut choisir n'importe quel profil.
- Un cœur relie un émetteur à un destinataire. Une contrainte unique empêche le doublon dans un même sens ; deux cœurs réciproques constituent un match. Les actions de choix, d'envoi et de retrait utilisent POST et un jeton CSRF.
- Découvrir exclut le profil courant, les profils auxquels il a déjà envoyé un cœur et les profils concernés par un blocage. Les filtres portent sur la ville et la tranche d'âge.
- La modification d'une fiche est réservée au profil actuellement sélectionné dans la session de démonstration.
- Les statistiques présentent les profils actifs, les cœurs, leur répartition par ville et les profils ayant reçu le plus de cœurs.

## Routes principales

| Nom | Méthode | Chemin | Rôle |
| --- | --- | --- | --- |
| `profil_index` | GET | `/profils` | Liste et recherche des profils |
| `profil_nouveau` | GET, POST | `/profils/nouveau` | Création d'un profil |
| `profil_show` | GET | `/profils/{id}` | Fiche d'un profil |
| `profil_modifier` | GET, POST | `/profils/{id}/modifier` | Modification du profil courant |
| `profil_bloquer` | POST | `/profils/{id}/bloquer` | Bloquer un profil |
| `demo_connexion` | GET | `/demo/connexion` | Choix d'un profil |
| `demo_choisir` | POST | `/demo/connexion/{id}` | Sélection d'un profil |
| `demo_deconnexion` | POST | `/demo/deconnexion` | Quitter le profil courant |
| `coeur_envoyer` | POST | `/profils/{id}/coeur` | Envoyer un cœur |
| `coeur_mes_coeurs` | GET | `/mes-coeurs` | Cœurs envoyés, reçus et matchs |
| `coeur_retirer` | POST | `/coeurs/{id}/retirer` | Retirer un cœur envoyé |
| `profil_decouvrir` | GET | `/decouvrir` | Découvrir et filtrer les profils |
| `stats_index` | GET | `/statistiques` | Statistiques |

La liste complète des routes, y compris celles des anciens TP, est disponible avec `php bin/console debug:router` dans le conteneur PHP.

## Limites et vérifications

L'application est un prototype local : il n'y a pas de véritables comptes ni de contrôle d'identité. Le sélecteur de profil ne constitue pas une protection d'accès. Les données de démonstration sont fictives et concernent des personnes majeures.

Concernant les difficulés et les choix, j'ai passé beaucoup de temps dessus car compliqué de comprendre certains thèmes.
J'ai essayé de faire les exercices de pour aller plus loin, bloquer un profil restait dans la continuité des choses (coeur et profil), il n'a pas été trop difficile à réaliser (sans être facile non plus..),cependant, la 2 m'a posé difficulté a comprendre même avec de l'aide de la syntaxe sur internet. Comme c'est facultatif et que l'ia est interdite dans le code, après plusieurs essais, j'ai abandonné. Pour la 3, je ne me rappelais plus de comment j'avais fait le tri et j'avais du m'aider de l'ia alors je ne l'ai pas refait

Les réponses aux questions de réflexion se trouvent dans `apptuteur/REPONSES_PROJET.md`. Le dépôt ne contient pas `vendor/` ni `.env.local` ; les dépendances sont restaurées avec Composer.
