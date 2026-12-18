# Journal de travail : ETU004694

**Nom et prénom :** Stéphanie Tuverson  
**Numéro d'étudiant :** ETU004694  
**Rôle dans le binôme :** developpeur
**Dépôt :** https://github.com/stephanie232/cantine-s3-stephanie-biza  
**Binôme :** Zafimanjaka Biza Francie ETU004990

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T1 : création de la route POST `/reserver` dans `public/index.php`. Récupération des données du formulaire et insertion d'une réservation dans SQLite avec une requête préparée. | À compléter avec le hash du commit T1 | Vérification de l'affichage de la page d'accueil (HTTP 200), envoi du formulaire (HTTP 200) et vérification de l'insertion dans la base SQLite. | À compléter après relecture par mon binôme. |

## Difficultés rencontrées

- Au début, j'avais du mal à comprendre comment relier le formulaire à la base de données avec la route POST.
- J'ai appris à récupérer les valeurs envoyées par le formulaire avec `$_POST`.
- J'ai également compris l'intérêt de `prepare()` et `execute()` pour insérer les données dans SQLite sans mettre directement les variables dans la requête SQL.

## Apprentissages

J'ai compris comment fonctionne une réservation depuis le formulaire jusqu'à son enregistrement dans la base de données.

J'ai appris à créer une route POST avec Flight, à récupérer les informations saisies et à utiliser une requête préparée PDO.

J'ai aussi compris qu'il faut vérifier les données avant de les enregistrer pour éviter d'avoir des réservations incorrectes.