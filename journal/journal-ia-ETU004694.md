# Journal IA : ETU004694

**Nom et prénom :** Stéphanie Tuverson  
**Numéro d'étudiant :** ETU004694  

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | ChatGPT | M'aider à comprendre et à réaliser la route POST `/reserver` avec Flight PHP et SQLite. | **Modifiée.** J'ai utilisé les explications pour comprendre la récupération des données du formulaire et l'insertion avec PDO. J'ai ensuite adapté le code à mon projet. | Vérification de la syntaxe avec `php -l public/index.php`, affichage de la page et essai d'enregistrement d'une réservation. | À compléter avec le hash du commit T1 |
| 2 | 2026-12-18 | ChatGPT | M'expliquer comment préparer et envoyer mes modifications sur GitHub avec `git add`, `git commit` et `git push`. | **Gardée.** Les explications m'ont aidée à comprendre les étapes pour enregistrer mon travail et l'envoyer sur le dépôt distant. | Vérification avec `git status` pour contrôler les fichiers préparés avant le commit. | À compléter avec le hash du commit T1 |

## Bilan personnel

Une difficulté que j'ai rencontrée était de comprendre comment les données du formulaire arrivent dans la route POST et comment les enregistrer dans la base de données.

L'IA m'a aidée à comprendre les étapes, mais j'ai aussi appris qu'il faut vérifier le code avant de considérer le travail comme terminé.

J'ai notamment compris qu'une requête d'insertion ne doit pas être exécutée avant les validations des données. Je dois donc vérifier que les informations sont correctes avant de les enregistrer.

Je sais maintenant expliquer le rôle de `$_POST`, de `prepare()` et de `execute()` dans mon code.