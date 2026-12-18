<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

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

    //2-requete sql
    $sql ='INSERT INTO reservations 
                    (client,menu,couverts,date_debut,date_fin,montant, statut,date_reservation,date_annulation,remboursement)
                    VALUES
                    (:client, :menu, :couverts, :date_debut, :date_fin,0, :statut, :date_reservation, NULL, 0)';
    $stmt = $pdo->prepare($sql);

    //3 execution de la requete avec les données
    $stmt->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => $couverts,
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin,
        ':statut' => 'confirmee',
        ':date_reservation' => $dateJour,
    ]);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),

        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),

        'message' => 'Réservation enregistrée avec succès !',
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);


});




// T6 : Route pour annuler une réservation avec remboursement (R8).
Flight::route('POST /annuler/@id', function (string $id) {

    $pdo = Database::connexion();

    // 1. Récupérer la date du jour envoyée par le formulaire.
    $dateJour = $_POST['date_jour'] ?? '2026-03-02';

    // 2. Rechercher la réservation avec son numéro.
    $stmt = $pdo->prepare(
        'SELECT * FROM reservations WHERE id = :id'
    );

    $stmt->execute([
        ':id' => $id
    ]);

    $reservation = $stmt->fetch();

    $erreur = null;
    $message = null;
    $type = 'succes';

    // 3. Vérifier si la réservation existe.
    if ($reservation === false) {

        $erreur = 'R8 : Numéro de réservation inconnu.';

    // 4. Vérifier si elle est déjà annulée.
    } elseif ($reservation['statut'] === 'annulee') {

        $erreur = 'R8 : Cette réservation est déjà annulée.';

    // 5. Vérifier la date du jour.
    } else {

        $date = DateTime::createFromFormat('!Y-m-d', $dateJour);

        if (
            $date === false ||
            $date->format('Y-m-d') !== $dateJour
        ) {
            $erreur = 'R8 : Date du jour invalide.';

        } else {

            // 6. Calculer l'écart entre aujourd'hui et le début de la réservation.
            $dateDebut = new DateTime($reservation['date_debut']);

            $ecart = (int) $date->diff($dateDebut)->format('%r%a');

            // 7. Déterminer le pourcentage de remboursement.
            if ($ecart < 0) {

                $erreur = 'R8 : Impossible d’annuler une réservation déjà commencée.';

            } else {

                if ($ecart >= 7) {
                    $pourcentage = 100;

                } elseif ($ecart >= 3) {
                    $pourcentage = 50;

                } else {
                    $pourcentage = 0;
                }

                // 8. Calculer le remboursement en Ariary.
                $remboursement = intdiv(
                    (int) $reservation['montant'] * $pourcentage,
                    100
                );

                // 9. Enregistrer l'annulation sans supprimer la réservation.
                $stmt = $pdo->prepare(
                    "UPDATE reservations
                     SET statut = 'annulee',
                         date_annulation = :date_annulation,
                         remboursement = :remboursement
                     WHERE id = :id
                       AND statut = 'confirmee'"
                );

                $stmt->execute([
                    ':date_annulation' => $dateJour,
                    ':remboursement' => $remboursement,
                    ':id' => $id
                ]);

                if ($stmt->rowCount() === 1) {

                    $message = "Réservation annulée. Remboursement : "
                        . number_format($remboursement, 0, ',', ' ')
                        . " Ar.";

                } else {

                    $erreur = 'R8 : Cette réservation ne peut pas être annulée.';
                }
            }
        }
    }

    // 10. Afficher le résultat.
    if ($erreur !== null) {
        $message = $erreur;
        $type = 'erreur';
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query(
            'SELECT * FROM reservations ORDER BY date_debut, id'
        )->fetchAll(),

        'menus' => $pdo->query(
            'SELECT code, libelle, prix FROM menus ORDER BY prix'
        )->fetchAll(),

        'message' => $message,
        'type' => $type,
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});

Flight::start();
