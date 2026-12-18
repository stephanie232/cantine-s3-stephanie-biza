# Journal IA : ETU004694

**Nom et prénom :** Stéphanie Tuverson  
**Numéro d'étudiant :** ETU004694  

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | ChatGPT | M'aider à comprendre et à réaliser la route POST `/reserver` avec Flight PHP et SQLite. | **Modifiée.** J'ai utilisé les explications pour comprendre la récupération des données du formulaire et l'insertion avec PDO. J'ai ensuite adapté le code à mon projet. | Vérification de la syntaxe avec `php -l public/index.php`, affichage de la page et essai d'enregistrement d'une réservation. | T1 journal |
| 2 | 2026-12-18 | ChatGPT | M'expliquer comment préparer et envoyer mes modifications sur GitHub avec `git add`, `git commit` et `git push`. | **Gardée.** Les explications m'ont aidée à comprendre les étapes pour enregistrer mon travail et l'envoyer sur le dépôt distant. | Vérification avec `git status` pour contrôler les fichiers préparés avant le commit. |  T1 journal |
|3|2026-12-18|chatGpt|M'aider à ajouter les validations R1 et R2 dans la route de réservation.|Modifiée. La première version de mon code exécutait l'insertion SQL avant les validations. J'ai corrigé l'ordre pour vérifier les informations avant de faire l'insertion.|À compléter après les tests des noms, des couverts, des menus et des dates.|T2 journal|
| 4 | 2026-12-18 | ChatGPT | M'aider à compléter le fichier `NOTES.md` avec les décisions prises pendant le développement et les réponses aux questions de réflexion. | **Modifiée.** J'ai utilisé les propositions pour compléter mes réponses, puis je les ai adaptées à notre travail et aux consignes du professeur. | Vérification des réponses avec l'énoncé du TP et conservation des commentaires et des aides du professeur. | T4 |


## Bilan personnel

Une difficulté que j'ai rencontrée était de comprendre comment les données du formulaire arrivent dans la route POST et comment les enregistrer dans la base de données.

L'IA m'a aidée à comprendre les étapes, mais j'ai aussi appris qu'il faut vérifier le code avant de considérer le travail comme terminé.

J'ai notamment compris qu'une requête d'insertion ne doit pas être exécutée avant les validations des données. Je dois donc vérifier que les informations sont correctes avant de les enregistrer.

Je sais maintenant expliquer le rôle de `$_POST`, de `prepare()` et de `execute()` dans mon code.


Une erreur importante que j'ai rencontrée concernait l'insertion de la réservation avant les validations. Cela aurait permis d'enregistrer des informations incorrectes. J'ai compris qu'il faut d'abord vérifier les données et ensuite seulement effectuer l'insertion.

J'ai également utilisé l'IA pour organiser les informations dans le fichier `NOTES.md` et formuler les réponses aux questions de réflexion. Cela m'a permis de mieux comprendre les décisions prises pendant le développement et l'importance de respecter les consignes du projet.

Je retiens que l'IA est un outil d'aide, mais que je dois toujours vérifier les propositions et être capable d'expliquer moi-même le fonctionnement de mon code.