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
Flight::route('POST /reserver', function () {
    $saisie = [
        'client' => trim((string) ($_POST['client'] ?? '')),
        'menu' => (string) ($_POST['menu'] ?? ''),
        'couverts' => (string) ($_POST['couverts'] ?? ''),
        'date_debut' => (string) ($_POST['date_debut'] ?? ''),
        'date_fin' => (string) ($_POST['date_fin'] ?? ''),
    ];
    $dateJour = (string) ($_POST['date_jour'] ?? '');

    $pdo = Database::connexion();
    $requete = $pdo->prepare(
        "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES
            (:client, :menu, :couverts, :date_debut, :date_fin, 0, 'confirmee', :date_reservation)"
    );
    $requete->execute([
        'client' => $saisie['client'],
        'menu' => $saisie['menu'],
        'couverts' => (int) $saisie['couverts'],
        'date_debut' => $saisie['date_debut'],
        'date_fin' => $saisie['date_fin'],
        'date_reservation' => $dateJour,
    ]);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => 'Réservation enregistrée.',
        'type' => 'succes',
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});

Flight::start();
