# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | TUverson Nirina Stephanie | ETU004694 | stephanie232 |
| Étudiant B | Razafimanjaka Biza Francie | ETU004990 | Francie05 |

Adresse du dépôt public : https://github.com/stephanie232/cantine-s3-stephanie-biza

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.

Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

1. **Validation des données :** les règles R1 et R2 sont vérifiées côté serveur dans la route `POST /reserver`, avant l'enregistrement de la réservation. Cela permet de refuser les données incorrectes avant leur insertion dans la base de données.

2. **Disponibilité :** les règles R3 et R4 sont vérifiées dans le fichier `src/Disponibilite.php`. La méthode `verifierDelai()` contrôle le délai minimum de réservation et la méthode `verifierDisponibilite()` contrôle le nombre de couverts disponibles pour chaque jour de la période.

3. **Réservations annulées :** seules les réservations ayant le statut `confirmee` sont prises en compte dans le calcul de la disponibilité. Les réservations annulées ne doivent donc plus bloquer les places.

4. **Ordre des validations :** les règles sont vérifiées dans l'ordre R1, R2, R3 puis R4. Cet ordre permet d'afficher des messages d'erreur cohérents et prévisibles.

5. **Requêtes SQL :** nous utilisons des requêtes préparées avec `prepare()` et `execute()` afin de sécuriser les échanges avec la base de données et d'éviter de placer directement les données saisies dans les requêtes SQL.

6. **Gestion des dates :** la date du jour est transmise en paramètre au lieu d'utiliser directement l'horloge du serveur. Cela permet de réaliser des tests reproductibles.

7. **Travail en binôme :** chaque étudiant réalise sa tâche, teste son code et effectue une relecture du travail de l'autre étudiant conformément à la répartition du sujet.

---

## Réponses aux questions de réflexion

### Niveau 1

**1. Les champs du formulaire sont en texte libre. Pourquoi ne pas compter seulement sur les contrôles du navigateur (champ « nombre », champ « date ») ?**

Les contrôles du navigateur facilitent la saisie, mais ils ne garantissent pas que les données reçues sont correctes. Ils peuvent être contournés en désactivant JavaScript, en modifiant le formulaire ou en envoyant directement une requête HTTP. Il est donc nécessaire de vérifier les données côté serveur avec PHP avant de les enregistrer dans la base de données.

**2. Une réservation annulée ne doit jamais compter dans la disponibilité. Dans votre code, à quel endroit cette règle est-elle appliquée ? Que verrait Mme Hanta si on l'oubliait ?**

Cette règle est appliquée dans la méthode `couvertsReserves()` du fichier `src/Disponibilite.php`, grâce à la condition SQL `WHERE statut = 'confirmee'`. Cette condition permet de compter uniquement les réservations confirmées. Si elle était oubliée, les réservations annulées continueraient à être comptabilisées. Mme Hanta pourrait alors recevoir un refus alors qu'il reste réellement des places disponibles.

**3. Pourquoi vérifier les règles dans un ordre fixe ? Donnez un exemple de saisie qui viole deux règles à la fois, et indiquez laquelle s'affiche.**

Vérifier les règles dans un ordre fixe permet d'obtenir des messages d'erreur cohérents et prévisibles. Les règles sont vérifiées dans l'ordre R1, R2, R3 puis R4. Par exemple, si un client saisit un nombre de couverts égal à 0 et une date invalide, la règle R1 sera vérifiée en premier. Le message de refus affiché sera donc celui de R1.

### Niveau 2

**1. Pourquoi garde-t-on l'argent en entiers (Ariary) plutôt qu'en nombres à virgule ? Cherchez dans PHP le résultat de `0.1 + 0.2 == 0.3` et expliquez.**

Nous utilisons des nombres entiers pour représenter les montants en Ariary afin d'éviter les erreurs de précision des nombres décimaux. En PHP, l'expression `0.1 + 0.2 == 0.3` renvoie généralement `false`, car les nombres à virgule flottante ne sont pas toujours représentés exactement en mémoire. Pour les calculs financiers, nous utilisons donc des entiers et des fonctions comme `intdiv()` afin de conserver des résultats précis.

**2. Pourquoi marquer la réservation « annulée » plutôt que de supprimer la ligne ? Citez deux informations qu'on perdrait avec une suppression.**

Nous modifions le statut de la réservation en `annulee` au lieu de supprimer la ligne afin de conserver un historique. Si nous supprimions la réservation, nous perdrions les informations concernant la réservation initiale, notamment le client, le menu et le nombre de couverts. Nous perdrions également la trace de l'annulation et du remboursement. Conserver la ligne permet donc de consulter l'historique et d'éviter qu'une réservation soit annulée plusieurs fois.

**3. Pourquoi passer la date du jour en paramètre plutôt que de lire l'horloge du serveur ? Donnez deux avantages pour les tests.**

Passer la date du jour en paramètre permet de contrôler précisément la date utilisée pendant les tests. Premièrement, nous pouvons tester les limites des règles sans attendre une date réelle, par exemple vérifier si une réservation respecte exactement le délai minimum. Deuxièmement, les tests donnent toujours les mêmes résultats, quel que soit le jour où ils sont exécutés ou l'ordinateur utilisé.