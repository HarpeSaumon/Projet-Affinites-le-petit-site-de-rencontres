# Réponses - Projet Symfony Affinités

Ce fichier rassemble les réponses aux questions de réflexion du sujet.

# Informations concernant l'IA :

- J'ai utilisé de l'ia pour le css, rien de très fou, juste du css "basique" afin que le site soit plus intuitif. 

- J'ai aussi utilisé l'IA pour le README et ce même fichier. 
Pour ce fichier, mes réponses ne sont pas faites avec l'ia, seulement la structure du document. 
Le readme, lui a été optimisé grâce a l'ia pour assurer une comréhension pour l'installation du projet. 

-Les commentaires ont entièrement été faits avec l'IA, cependant, j'ai regardé chaque commentaire ajouté afin de vérifier s'il était utile et s'il etait facile a comprendre


## Partie 1 - Le profil courant

### Question 5

**Pourquoi conserver l'identifiant en session plutôt que l'objet `Profil` lui-même ? Pourquoi relire le profil en base à chaque requête ?**

Conserver l'identifiant en session permet de fiabiliser le tout parce que l'identifiant ne peut pas changer alors que le profil peut etre modifié et il faudrait donc mettre a jour a chaque fois, et ca pourrait parfois causer des problèmes car si ce n'est pas mis a jour, la session peut stocker une ancienne version du profil. Ensuite, relire le profil en base a chaque requete permet de le mettre a jour si jamais des modifications ont été apportées.

### Question 6

**Pourquoi les routes qui modifient la session sont-elles en POST avec un jeton CSRF, alors qu'elles n'écrivent rien en base ?**

Les routes qui modifient la session sont en POST avec un jeton CSRF
alors qu'elles n'ecrivent rien pour éviter qu'une modification non  demandée de cet état par un autre site (attaque CSRF) peut compromettre la sécurité ou l'expérience du user.

## Partie 2 - Envoyer un cœur

### Question 2

**Quel est le type PHP de la propriété `$emetteur` : un entier ou un objet ?**

C'est '?Profil', et c'est un objet.

### Question 6

**Que deviennent les propriétés `emetteur` et `destinataire` dans la table `coeur` ? Que se passe-t-il pour les cœurs d'un profil supprimé ?**

Dans coeur, emetteur et destinataire sont devenues les clés étrangères emetteur_id et destinataire_id. L’index c'est coeur_unique, (empêche d’enregistrer deux fois le même cœur entre un même émetteur et un même destinataire). Vu qu'on a ajouté onDelete: 'CASCADE', si un profil est supprimé définitivement, tous les cœurs où il est émetteur ou destinataire sont aussi supprimés automatiquement.

### Question 10

**Que compare Doctrine lorsque `findOneBy()` reçoit des objets `Profil` pour une relation ?**

findOneBy() compare les id des objets Profil avec les colonnes emetteur_id et destinataire_id de la table coeur ce qui permet de vérifier si un cœur existe entre les 2 profils.

### Question 11

**Pourquoi l'envoi d'un cœur ne doit-il jamais passer par un simple lien GET ?**

Parce que ca modifie la bd, ca ajt une ligne dans la table coeur. Si c'était un get, un coeur pourrait etre envoyé sans que le user ai vraiment voulu le faire (pourrait etre déclenchée automatiquement) alors qu'avec un post + jeton csrf, on est surs que c'est le user qui voulait.

## Partie 3 - Mes cœurs et mes matchs

### Question 3

**Que représentent `c` et `r` dans la requête ? Pourquoi la condition de jointure inverse-t-elle émetteur et destinataire ?**

c et r sont deux alias de l’entité Coeur. c c'est un cœur envoyé par le profil courant et r représente (peut etre) cœur envoyé en retour. La condition inverse l’émetteur et le destinataire pour vérifier que le destinataire de c a également envoyé un cœur à son émetteur (pour voir s'il y a un match)

### Question 4

**Combien de requêtes la page « Mes cœurs » exécute-t-elle d'après la barre de débogage Symfony ?**

Apres le test, la page « Mes cœurs » a exécuté 5 requêtes SQL. Ce nombre peut varier selon les données affichées.

### Question 8

**Pourquoi faut-il vérifier côté serveur que le cœur appartient au profil courant, même si le bouton n'apparaît que pour ses propres cœurs ?**

Il faut vérifier côté serveur que le profil courant est bien l’émetteur du cœur parce que masquer le bouton dans la page ne suffit pas à protéger entièrement, un user pourrait envoyer une requête directement pour tenter de retirer un cœur envoyé par quelqu’un d’autre c'est ce que la vérif empêche de faire. 

## Partie 4 - Découvrir des profils

### Question 4

**Pourquoi la liste d'exclusion n'est-elle jamais vide et en quoi cela est-il utile avec `NOT IN` ?**

Elle n'est jamais vide car elle contient tjr au moins l'id du profil courant et ca sert car comme ca NOT IN a toujours une valur a placer dans la liste pour eviter de gerer le cas de la lise vide pour NOT IN

### Question 5

**Pourquoi ne peut-on pas écrire `p.age` dans la requête alors que `profil.age` fonctionne dans Twig ?**

On ne peut pas ecrire p.age car l'age n'est pas une colonne dans la base (calculé par getAge()). Dans twig, profil.age fonctionne car twig appelle automatiquement getAge().

## Partie 5 - Finitions Twig et statistiques

### Question 8

**Pourquoi peut-on écrire `ligne.ville` dans Twig alors que les résultats sont des tableaux et non des objets ?**

On peut ecrire ligne.ville car dans twig "." sert a acceder a une clé de tableau mais aussi on peut l’utiliser pour accéder à une propriété ou à un getter d’objet, "." ne sert pas que pour les objets. ICi ville est une clé du tableau renvoyé par Doctrine.

## Pour aller plus loin 

### Question de réflexion

La duplication de profilCourant() nous force à  garder plusieurs copies qui peuvent devenir différentes. Un service injecté dans les contrôleurs permettrait de centraliser cette logique dans une seule classe. La règle autorisant les messages uniquement entre matchs pourrait être placée dans un service de messagerie, qui vérifierait l’existence du match avant d’enregistrer un message.

