<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Disponibilite;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
//Route pour rnregistrer une reservation .
Flight::route('POST /reserver', function() {
    $pdo = Database::connexion();

    //1-REcuperer les données du formulaire
    $client =$_POST['client'] ?? '';
    $menu =$_POST['menu'] ?? '';
    $couverts =$_POST['couverts'] ?? '';
    $dateDebut =$_POST['date_debut'] ?? '';
    $dateFin =$_POST['date_fin'] ?? '';
    $dateJour =$_POST['date_jour'] ?? '';

<<<<<<< HEAD
     // 3. R3 : vérifier le délai de préparation
    $erreur = Disponibilite::verifierDelai($dateJour, $dateDebut);

    // 4. R4 : vérifier la disponibilité
    // On vérifie R4 seulement si R3 n'a pas détecté d'erreur.
    if ($erreur === null) {
        $erreur = Disponibilite::verifierDisponibilite(
            $pdo,
            $dateDebut,
            $dateFin,
            (int) $couverts
        );
    }

    // 5. Si une règle refuse la réservation, ne rien enregistrer.
    if ($erreur !== null) {

        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message' => $erreur,
            'type' => 'erreur',
            'saisie' => $_POST,
            'dateJour' => $dateJour,
        ]);

        return;
    }

    // 6. Enregistrer la réservation si toutes les règles sont respectées.
    $sql = 'INSERT INTO reservations
        (client, menu, couverts, date_debut, date_fin, montant,
         statut, date_reservation, date_annulation, remboursement)
        VALUES
        (:client, :menu, :couverts, :date_debut, :date_fin, 0,
         :statut, :date_reservation, NULL, 0)';

    $stmt = $pdo->prepare($sql);
=======
    // Éviter de traiter des tableaux comme des chaînes
    $client = is_string($client) ? trim($client) : '';
    $menu = is_string($menu) ? $menu : '';
    $couverts = is_string($couverts) ? $couverts : '';
    $dateDebut = is_string($dateDebut) ? $dateDebut : '';
    $dateFin = is_string($dateFin) ? $dateFin : '';
    $dateJour = is_string($dateJour) ? $dateJour : '2026-03-02';
>>>>>>> 85ec5cb75d52fd4f40f224386eb62edad2c867f9

    $erreur = null;

    // 2. R1 : Vérification du nom du client

    // Compter les caractères, y compris les lettres accentuées
    $nombreCaracteres = preg_match_all('/./us', $client);

    if (
        $nombreCaracteres === false
        || $nombreCaracteres < 1
        || $nombreCaracteres > 40
    ) {
        $erreur = "R1 : Le nom du client doit contenir entre 1 et 40 caractères.";
    }


     // 3. R1 : Vérification du nombre de couverts

    if ($erreur === null) {

        $nombreCouverts = filter_var(
            $couverts,
            FILTER_VALIDATE_INT
        );

        if (
            $nombreCouverts === false
            || $nombreCouverts < 1
            || $nombreCouverts > 50
        ) {
            $erreur = "R1 : Le nombre de couverts doit être un entier entre 1 et 50.";
        }
    }

    // 4. R1 : Vérification de l'existence du menu

    if ($erreur === null) {

        $stmtMenu = $pdo->prepare(
            'SELECT COUNT(*) FROM menus WHERE code = :menu'
        );

        $stmtMenu->execute([
            ':menu' => $menu
        ]);

        if ((int)$stmtMenu->fetchColumn() === 0) {
            $erreur = "R1 : Le menu sélectionné n'existe pas.";
        }
    }


    // 5. R2 : Vérification du format des dates

    if ($erreur === null) {

        $formatDebut = preg_match(
            '/^\d{4}-\d{2}-\d{2}$/',
            $dateDebut
        );

        $formatFin = preg_match(
            '/^\d{4}-\d{2}-\d{2}$/',
            $dateFin
        );

        if (!$formatDebut || !$formatFin) {

            $erreur = "R2 : Les dates doivent respecter le format AAAA-MM-JJ.";

        } else {

            // 6. R2 : Vérifier que les dates existent réellement

            $debutValide = checkdate(
                (int)substr($dateDebut, 5, 2),
                (int)substr($dateDebut, 8, 2),
                (int)substr($dateDebut, 0, 4)
            );

            $finValide = checkdate(
                (int)substr($dateFin, 5, 2),
                (int)substr($dateFin, 8, 2),
                (int)substr($dateFin, 0, 4)
            );

            if (!$debutValide || !$finValide) {

                $erreur = "R2 : Une ou plusieurs dates n'existent pas.";

            } elseif ($dateFin < $dateDebut) {

                // 7. R2 : Vérifier l'ordre des dates

                $erreur = "R2 : La date de fin doit être supérieure ou égale à la date de début.";

            } else {

                // 8. R2 : Vérifier la durée maximale de 5 jours

                $debut = new DateTimeImmutable($dateDebut);
                $fin = new DateTimeImmutable($dateFin);

                $difference = $debut->diff($fin);

                // +1 car le premier jour compte aussi
                $nombreJours = (int)$difference->format('%a') + 1;

                if ($nombreJours > 5) {
                    $erreur = "R2 : La réservation ne peut pas dépasser 5 jours.";
                }
            }
        }
    }

    // 9. Enregistrement uniquement si R1 et R2 sont correctes

    if ($erreur === null) {

        $sql = 'INSERT INTO reservations
            (
                client,
                menu,
                couverts,
                date_debut,
                date_fin,
                montant,
                statut,
                date_reservation,
                date_annulation,
                remboursement
            )
            VALUES
            (
                :client,
                :menu,
                :couverts,
                :date_debut,
                :date_fin,
                0,
                :statut,
                :date_reservation,
                NULL,
                0
            )';

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':client' => $client,
            ':menu' => $menu,
            ':couverts' => (int)$couverts,
            ':date_debut' => $dateDebut,
            ':date_fin' => $dateFin,
            ':statut' => 'confirmee',
            ':date_reservation' => $dateJour,
        ]);

        $message = 'Réservation enregistrée avec succès !';
        $type = 'succes';

        $saisie = [];

    } else {

        // Aucune réservation n'est enregistrée en cas d'erreur
        $message = $erreur;
        $type = 'erreur';

        // Garder les valeurs saisies dans le formulaire
        $saisie = [
            'client' => $client,
            'menu' => $menu,
            'couverts' => $couverts,
            'date_debut' => $dateDebut,
            'date_fin' => $dateFin,
        ];
    }

    // 10. Affichage du résultat

    Flight::render('accueil', [
        'reservations' => $pdo->query(
            'SELECT * FROM reservations ORDER BY date_debut, id'
        )->fetchAll(),

        'menus' => $pdo->query(
            'SELECT code, libelle, prix FROM menus ORDER BY prix'
        )->fetchAll(),

        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);

});

Flight::start();
