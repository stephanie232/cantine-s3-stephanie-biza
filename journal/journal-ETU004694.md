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

| 3|2026-12-18|T2 : ajout des validations R1 et R2 dans public/index.php. Vérification du nom du client, du nombre de couverts, du menu et des dates avant l'enregistrement.|À compléter après les tests R1 et R2.|À compléter après relecture par mon binôme|


| 4 | 2026-12-18 | T4 : participation aux tests des fonctionnalités réalisées par mon binôme et vérification du fonctionnement général des réservations selon les cas prévus dans le sujet. |T4 | À compléter avec les numéros des tests réellement effectués. | T4. |

## Difficultés rencontrées

- Au début, j'avais du mal à comprendre comment relier le formulaire à la base de données avec la route POST.
- J'ai appris à récupérer les valeurs envoyées par le formulaire avec `$_POST`.
- J'ai également compris l'intérêt de `prepare()` et `execute()` pour insérer les données dans SQLite sans mettre directement les variables dans la requête SQL.

Pour T2, j'ai rencontré une difficulté avec l'ordre des instructions. Au début, l'insertion SQL était exécutée avant les validations. J'ai compris qu'il faut d'abord vérifier les données et enregistrer la réservation seulement si elles sont correctes.

J'ai aussi compris qu'il est important de tester plusieurs situations, notamment les saisies incorrectes, pour vérifier que l'application refuse bien les réservations qui ne respectent pas les règles.

## Apprentissages

J'ai compris comment fonctionne une réservation depuis le formulaire jusqu'à son enregistrement dans la base de données.

J'ai appris à créer une route POST avec Flight, à récupérer les informations saisies et à utiliser une requête préparée PDO.

J'ai aussi compris qu'il faut vérifier les données avant de les enregistrer pour éviter d'avoir des réservations incorrectes.

Je sais expliquer le rôle de trim(), filter_var(), checkdate() et DateTimeImmutable() dans les vérifications que j'ai ajoutées.

J'ai appris qu'il est important de travailler avec mon binôme, de vérifier son travail et de comparer les résultats obtenus avec les cas de test du sujet.