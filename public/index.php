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

Flight::start();
