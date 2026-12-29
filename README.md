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

Le README détaillé, les routes, les choix et les limites sont dans [apptuteur/README.md](apptuteur/README.md). Les réponses aux questions sont dans `apptuteur/REPONSES_PROJET.md`. Le choix d'un profil est une simulation et ne constitue pas une authentification.
