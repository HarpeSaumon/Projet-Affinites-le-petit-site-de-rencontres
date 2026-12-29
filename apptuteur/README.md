# Affinités

Prototype local de site de rencontres réalisé avec Symfony, Twig et Doctrine. L'application permet de choisir un profil de démonstration, découvrir d'autres profils, envoyer et retirer des cœurs, consulter les matchs et afficher des statistiques.

## Prérequis et lancement

- Docker Desktop et Docker Compose.
- Les ports locaux 8000 et 8081 disponibles.

Les instructions ci-dessous concernent la configuration Docker alternative située dans `apptuteur/`. Pour utiliser l'environnement fourni à la racine du dépôt `ressources`, suivre le [README à la racine](../README.md).

Depuis le dossier `apptuteur`, démarrer les conteneurs :

Si l'ancien environnement du TP utilise déjà les ports 8000 et 8081, l'arrêter d'abord depuis son dossier avec `docker compose down` (sans `-v`). Le nouvel environnement utilise un volume distinct : il démarre donc avec une base séparée, sans effacer l'ancienne.

```bash
docker compose up -d --build
docker compose exec app bash
cd /var/www
composer install
```

Créer `.env.local` à la racine du dépôt, qui n'est pas versionné, avec la connexion correspondant au service MySQL :

```dotenv
DATABASE_URL="mysql://user:password@db:3306/symfony_db?charset=utf8mb4"
```

Dans le conteneur PHP, initialiser la base et charger les profils fictifs :

```bash
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console app:charger-profils
php bin/console doctrine:schema:validate
```

La commande de chargement peut être relancée : elle ignore les pseudos déjà présents. Le premier démarrage de MySQL peut prendre quelques instants.

- Application : http://localhost:8000/profils
- Choix d'un profil : http://localhost:8000/demo/connexion
- Statistiques : http://localhost:8000/statistiques
- phpMyAdmin : http://localhost:8081 — utilisateur `user`, mot de passe `password`, base `symfony_db` dans l'environnement fourni.

Pour arrêter les conteneurs, sortir du shell avec `exit`, puis, depuis la racine du dépôt :

```bash
docker compose down
```

Ne pas ajouter `-v` si l'on souhaite conserver les données du volume MySQL.

## Fonctionnalités et choix

- Les profils sont enregistrés en base avec Doctrine ; leur âge est calculé à partir de leur date de naissance.
- La connexion est simulée : on choisit un profil actif et son identifiant est conservé en session. Il ne s'agit pas d'une authentification : toute personne ayant accès à l'application peut choisir n'importe quel profil.
- Un cœur relie un émetteur à un destinataire. Une contrainte unique empêche le doublon dans un même sens ; deux cœurs réciproques constituent un match. Les actions de choix, d'envoi et de retrait utilisent POST et un jeton CSRF.
- Découvrir exclut le profil courant et les profils auxquels il a déjà envoyé un cœur. Les filtres portent sur la ville et la tranche d'âge.
- La modification d'une fiche est réservée au profil actuellement sélectionné dans la session de démonstration.
- Les statistiques présentent les profils actifs, les cœurs, leur répartition par ville et les profils ayant reçu le plus de cœurs.

## Routes principales

| Nom | Méthode | Chemin | Rôle |
| --- | --- | --- | --- |
| `profil_index` | GET | `/profils` | Liste et recherche des profils |
| `profil_nouveau` | GET, POST | `/profils/nouveau` | Création d'un profil |
| `profil_show` | GET | `/profils/{id}` | Fiche d'un profil |
| `profil_modifier` | GET, POST | `/profils/{id}/modifier` | Modification du profil courant |
| `demo_connexion` | GET | `/demo/connexion` | Choix d'un profil |
| `demo_choisir` | POST | `/demo/connexion/{id}` | Sélection d'un profil |
| `demo_deconnexion` | POST | `/demo/deconnexion` | Quitter le profil courant |
| `coeur_envoyer` | POST | `/profils/{id}/coeur` | Envoyer un cœur |
| `coeur_mes_coeurs` | GET | `/mes-coeurs` | Cœurs envoyés, reçus et matchs |
| `coeur_retirer` | POST | `/coeurs/{id}/retirer` | Retirer un cœur envoyé |
| `profil_decouvrir` | GET | `/decouvrir` | Découvrir et filtrer les profils |
| `stats_index` | GET | `/statistiques` | Statistiques |

La liste complète, y compris les routes des anciens TP et du débogueur en développement, est disponible avec :

```bash
php bin/console debug:router
```

## Limites et vérifications

L'application est un prototype local : il n'y a pas de véritables comptes ni de contrôle d'identité. Le sélecteur de profil ne constitue pas une protection d'accès. Les données de démonstration sont fictives et concernent des personnes majeures. 

Concernant les difficulés et les choix, j'ai passé beaucoup de temps dessus car compliqué de comprendre certains thèmes. 
J'ai essayé de faire les exercices de pour aller plus loin, bloquer un profil restait dans la continuité des choses (coeur et profil), il n'a pas été trop difficile à réaliser (sans être facile non plus..),cependant, la 2 m'a posé difficulté a comprendre même avec de l'aide de la syntaxe sur internet. Comme c'est facultatif et que l'ia est interdite dans le code, après plusieurs essais, j'ai abandonné. Pour la 3, je ne me rappelais plus de comment j'avais fait le tri et j'avais du m'aider de l'ia alors je ne l'ai pas refait 

Les réponses aux questions de réflexion se trouvent dans `REPONSES_PROJET.md`. Le dépôt ne contient pas `vendor/` ni `.env.local` ; les dépendances sont restaurées avec Composer.
