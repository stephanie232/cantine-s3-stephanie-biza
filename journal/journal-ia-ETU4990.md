# Journal IA : ETU<numéro>

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** : Zafimanjaka Biza Francie
- **Numéro d'étudiant** : ETU4990

## Usages de l'IA

Une ligne par demande.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 14:30 | Claude | Écrire `src/Disponibilite.php` pour R3 (premier jour au moins 2 jours après la date du jour) et R4 (au plus 120 couverts par jour, réservations annulées ignorées). Contraintes : entiers, requêtes préparées, aucune lecture de l'horloge. | **[Gardée telle quelle / Modifiée : choisir et expliquer.]** Exemple si gardée : « Gardée : la requête compte seulement `statut = 'confirmee'`, la date du jour est un paramètre, et la requête est préparée, comme l'exige l'énoncé. » | **[À remplir après les tests.]** Exemple : « N1-15, N1-16 refusés R3, N1-17 accepté ; N1-18 et N1-20 acceptés, N1-19, N1-21 et N1-23 refusés R4, N1-22 et N1-24 acceptés. » | [hash de T3] |
| 2 | 2026-12-18 15:00 | Claude | Expliquer ce que fait `Disponibilite.php` (rôle de chaque fonction, exemple N1-19). | **Gardée.** Explication utilisée pour comprendre le code avant de le défendre à l'oral. | Relecture du fichier ligne par ligne ; [le cas N1-19 vérifié dans le navigateur] | [hash de T3] |
| 3 | 2026-12-18 13:45 | Claude | Aide à l'installation de l'environnement : PATH de PHP, installation de Composer, extension zip, clonage du dépôt. Aucun code du projet. | **Gardée.** Commandes Windows exécutées ; l'erreur « zip manquant » a été réglée en activant `extension=zip` dans `php.ini`. | `composer install`, `php bin/init-db.php` et `composer start` fonctionnent ; la page s'affiche sur `localhost:8000` | sans objet |
| 4 | 2026-12-18 15:35 | Claude | Écrire un script `bin/essai-t3.php` qui teste R3 et R4 sur une base en mémoire (cas N1-15 à N1-24). | **[Gardée / Modifiée : à choisir.]** Exemple : « Gardée, avec une correction de ma part : j'avais changé N1-16 en R4 ; je l'ai remis comme dans l'énoncé (début 2026-03-03, attendu R3). » | `php bin/essai-t3.php` : 10 lignes OK. [Cassé volontairement `statut = 'confirmee'` : N1-22 passe en ECHEC.] | [hash] |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :
- Une partie de mon code que je sais expliquer sans l'aide de l'IA :
