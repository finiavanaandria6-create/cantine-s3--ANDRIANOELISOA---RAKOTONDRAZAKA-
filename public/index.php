<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

function calculerMontantReservation(
    int $couvertsParJour,
    int $nombreJours,
    int $prixCouvert,
    int $ecartJours
): int {
    $nombreRepas = $couvertsParJour * $nombreJours;
    $montantBase = $nombreRepas * $prixCouvert;
    $montant = $montantBase;

    if ($ecartJours >= 2 && $ecartJours <= 4) {
        $montant += intdiv($montantBase * 10, 100);
    }

    if ($nombreRepas >= 100) {
        $montant -= intdiv($montant * 10, 100);
    }

    return intdiv($montant + 99, 100) * 100;
}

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
    $nombreCaracteres = preg_match_all('/./us', $saisie['client'], $caracteres);
    $couvertsValides = preg_match('/\A[0-9]+\z/', $saisie['couverts']) === 1
        && (int) $saisie['couverts'] >= 1
        && (int) $saisie['couverts'] <= 50;
    $menuRequete = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
    $menuRequete->execute(['code' => $saisie['menu']]);
    $prixCouvert = $menuRequete->fetchColumn();

    if ($nombreCaracteres === false || $nombreCaracteres < 1 || $nombreCaracteres > 40
        || !$couvertsValides || $prixCouvert === false) {
        $message = 'R1 : vérifiez le nom, le menu et le nombre de couverts.';
        $type = 'erreur';
    } else {
        $dateDebutValide = preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $saisie['date_debut']) === 1
            && checkdate(
                (int) substr($saisie['date_debut'], 5, 2),
                (int) substr($saisie['date_debut'], 8, 2),
                (int) substr($saisie['date_debut'], 0, 4)
            );
        $dateFinValide = preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $saisie['date_fin']) === 1
            && checkdate(
                (int) substr($saisie['date_fin'], 5, 2),
                (int) substr($saisie['date_fin'], 8, 2),
                (int) substr($saisie['date_fin'], 0, 4)
            );

        if (!$dateDebutValide || !$dateFinValide) {
            $message = 'R2 : les dates doivent être valides au format AAAA-MM-JJ.';
            $type = 'erreur';
        } else {
            $debut = new DateTimeImmutable($saisie['date_debut']);
            $fin = new DateTimeImmutable($saisie['date_fin']);
            $duree = (int) $debut->diff($fin)->format('%r%a') + 1;

            if ($duree < 1 || $duree > 5) {
                $message = 'R2 : la fin doit être le même jour ou après le début, pour 5 jours maximum.';
                $type = 'erreur';
            }
        }
    }

    if (!isset($message)) {
        $dateJourValide = preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $dateJour) === 1
            && checkdate(
                (int) substr($dateJour, 5, 2),
                (int) substr($dateJour, 8, 2),
                (int) substr($dateJour, 0, 4)
            );

        if (!$dateJourValide) {
            $message = 'R3 : la date du jour doit être valide au format AAAA-MM-JJ.';
            $type = 'erreur';
        } else {
            $jourCourant = new DateTimeImmutable($dateJour);
            $joursAvantDebut = (int) $jourCourant->diff($debut)->format('%r%a');
            if ($joursAvantDebut < 2) {
                $message = 'R3 : le premier jour doit être au moins 2 jours après la date du jour.';
                $type = 'erreur';
            }
        }
    }

    if (!isset($message)) {
        $sommeConfirmees = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour_debut
               AND date_fin >= :jour_fin"
        );

        for ($decalage = 0; $decalage < $duree; $decalage++) {
            $jour = $debut->modify("+{$decalage} days")->format('Y-m-d');
            $sommeConfirmees->execute([
                'jour_debut' => $jour,
                'jour_fin' => $jour,
            ]);
            $couvertsDejaReserves = (int) $sommeConfirmees->fetchColumn();

            if ($couvertsDejaReserves + (int) $saisie['couverts'] > 120) {
                $message = 'R4 : la capacité disponible est dépassée pour cette période.';
                $type = 'erreur';
                break;
            }
        }
    }

    if (!isset($message)) {
        $montant = calculerMontantReservation(
            (int) $saisie['couverts'],
            $duree,
            (int) $prixCouvert,
            $joursAvantDebut
        );
        $requete = $pdo->prepare(
            "INSERT INTO reservations
                (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES
                (:client, :menu, :couverts, :date_debut, :date_fin, :montant, 'confirmee', :date_reservation)"
        );
        $requete->execute([
            'client' => $saisie['client'],
            'menu' => $saisie['menu'],
            'couverts' => (int) $saisie['couverts'],
            'date_debut' => $saisie['date_debut'],
            'date_fin' => $saisie['date_fin'],
            'montant' => $montant,
            'date_reservation' => $dateJour,
        ]);
        $message = 'Réservation enregistrée. Montant : '
            . number_format($montant, 0, '', ' ')
            . ' Ar.';
        $type = 'succes';
        $saisie = [];
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    $dateJour = (string) ($_POST['date_jour'] ?? '');
    $pdo = Database::connexion();
    $message = null;
    $type = 'erreur';

    $dateJourValide = preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $dateJour) === 1
        && checkdate(
            (int) substr($dateJour, 5, 2),
            (int) substr($dateJour, 8, 2),
            (int) substr($dateJour, 0, 4)
        );

    $requete = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
    $requete->execute(['id' => $id]);
    $reservation = $requete->fetch();

    if (!$dateJourValide || $reservation === false || $reservation['statut'] !== 'confirmee') {
        $message = 'R8 : cette réservation ne peut pas être annulée.';
    } else {
        $jourCourant = new DateTimeImmutable($dateJour);
        $dateDebut = new DateTimeImmutable($reservation['date_debut']);
        $ecart = (int) $jourCourant->diff($dateDebut)->format('%r%a');

        if ($ecart < 0) {
            $message = 'R8 : la réservation a déjà commencé.';
        } else {
            if ($ecart >= 7) {
                $remboursement = (int) $reservation['montant'];
            } elseif ($ecart >= 3) {
                $remboursement = intdiv((int) $reservation['montant'], 2);
            } else {
                $remboursement = 0;
            }

            $miseAJour = $pdo->prepare(
                "UPDATE reservations
                 SET statut = 'annulee', date_annulation = :date_annulation, remboursement = :remboursement
                 WHERE id = :id AND statut = 'confirmee'"
            );
            $miseAJour->execute([
                'date_annulation' => $dateJour,
                'remboursement' => $remboursement,
                'id' => $id,
            ]);

            if ($miseAJour->rowCount() === 1) {
                $message = 'Réservation annulée. Remboursement : '
                    . number_format($remboursement, 0, '', ' ') . ' Ar.';
                $type = 'succes';
            } else {
                $message = 'R8 : cette réservation ne peut pas être annulée.';
            }
        }
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});

Flight::start();
