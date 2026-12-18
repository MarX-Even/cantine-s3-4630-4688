<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Annulation;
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

<<<<<<< HEAD
function verifie_reservation(string $client ,string $menus ,string $couverts,string $date_debut,string $date_fin,string $date_jour): bool
{
   $pdo = Database::connexion();

    ///Pour le cas R1
        $trimClient = trim($client);
        $R1Client = mb_strlen($trimClient);

        $sqlMenu = "SELECT * from menus where  code = ? ";
        $menu = $pdo->prepare($sqlMenu);
        $menu->execute([$menus]);
        $R1Menu = $menu->fetch();
=======
     function verifie_reservation(string $client ,string $menus ,string $couverts,string $date_debut,string $date_fin,string $date_jour): bool
    {
    $pdo = Database::connexion();
    $bool = false;
            $R1 = false;
            $R2 = false;
            $R3 = false;
            $R4 = false;
>>>>>>> 1c57108 (Etape 1 finale)
        

        ///Pour le cas R1
            $trimClient = trim($client);
            $R1Client = mb_strlen($trimClient);

            $sqlMenu = "SELECT * from menus where  code = ? ";
            $menu = $pdo->prepare($sqlMenu);
            $menu->execute([$menus]);
            $R1Menu = $menu->fetch();
            
                ////R1
            if ($R1Menu != null && (1 <= $R1Client && $R1Client <= 40 ) && (1 <= $couverts && $couverts <= 50)) {
                $R1 =  true;

                }
                
        ///Pour le cas R2 
            $trimDebut = trim($date_debut);
            $trimFin = trim($date_fin);
            $trimJour = trim($date_jour);
            $dateDebut = DateTimeImmutable::createFromFormat('!Y-m-d', $trimDebut);
            $errDebut  = DateTimeImmutable::getLastErrors();

            $dateFin = DateTimeImmutable::createFromFormat('!Y-m-d', $trimFin);
            $errFin  = DateTimeImmutable::getLastErrors();
            $dateJour = DateTimeImmutable::createFromFormat('!Y-m-d', $trimJour);
            $errJour  = DateTimeImmutable::getLastErrors();

<<<<<<< HEAD
function enregistrer( string $client ,string $menus ,string $couverts,string $date_debut,string $date_fin,string $date_jour): void
{
    $pdo = Database::connexion();
    $sql ="INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation, date_annulation)
=======
            
                if ($dateDebut != false && $dateFin != false && $dateJour != false &&
                $errDebut == false && $errFin == false && $errJour == false
                ) {
                    $R2 =  true;
                }

            ///POUR LE CAS R3
            if ($R2 == true) {
                $limit = $dateJour->modify('+2 days');
                if ($dateDebut >= $limit) {
                    $R3 = true;
                    }
                    }

           ///POUR LE CAS DE R4
        if ($R2 == true) {
            # code...
            $R4 = true;
            $capaciteMax = 120;
            $nbCouverts = (int) trim($couverts);

            $sql = "
            SELECT COALESCE(SUM(couverts), 0) AS total
            FROM reservations
            WHERE statut = 'confirmee'
            AND date_debut <= :jour
            AND date_fin >= :jour
            ";
            $stmt = $pdo->prepare($sql);

            $courant = $dateDebut;
            while ($courant <= $dateFin) {
                $stmt->execute(['jour' => $courant->format('Y-m-d')]);
                $dejaReserves = (int) $stmt->fetchColumn();

                if (($dejaReserves + $nbCouverts) > $capaciteMax) {
                    $R4 = false;
                    break;
                }

                $courant = $courant->modify('+1 day');
            }
        }

                if ($R1 == true && $R2 == true && $R3 ==  true && $R4 == true) {
                    $bool =  true;
                }
                return $bool;
    }


function enregistrer(string $client, string $menus, string $couverts, string $date_debut, string $date_fin, string $date_jour): void
{
    $pdo = Database::connexion();
    $sql = "INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation, date_annulation)
>>>>>>> 1c57108 (Etape 1 finale)
        VALUES (?, ?, ?, ?, ?, 0, 'confirmee', ?, NULL)";
    $save = $pdo->prepare($sql);
    $save->execute([$client, $menus, $couverts, $date_debut, $date_fin, $date_jour]);
}

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();   
    $donnees = Flight::request()->data->getData();
     $client    = trim((string) ($donnees['client'] ?? ''));
    $menu      = trim((string) ($donnees['menu'] ?? ''));
    $couverts  = trim((string) ($donnees['couverts'] ?? ''));
    $dateDebut = trim((string) ($donnees['date_debut'] ?? ''));
    $dateFin   = trim((string) ($donnees['date_fin'] ?? ''));
    $dateJour  = trim((string) ($donnees['date_jour'] ?? '2026-03-02'));

    $verify = verifie_reservation($client, $menu, $couverts, $dateDebut, $dateFin, $dateJour);
    if ($verify) {
        enregistrer($client, $menu, $couverts, $dateDebut, $dateFin, $dateJour);
        $message = 'Réservation enregistrée.';
        $type = 'succes';
        $saisie = [];
    }else {
        $message = 'Réservation refusée (vérifiez R1 à R4).';
        $type = 'erreur';
        $saisie = [
            'client'     => $client,
            'menu'       => $menu,
            'couverts'   => $couverts,
            'date_debut' => $dateDebut,
            'date_fin'   => $dateFin,
        ];
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => $message,
        'type'         => $type,
        'saisie'       => $saisie,
        'dateJour'     => $dateJour,
    ]);

});

Flight::route('POST /annuler/@id', function (string $id) {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();
    $dateJour = (string) ($donnees['date_jour'] ?? '2026-03-02');

    try {
        $resultat = (new Annulation($pdo))->annulerReservation((int) $id, $dateJour);
        $message = $resultat['message'];
        $type = $resultat['ok'] ? 'succes' : 'erreur';
    } catch (InvalidArgumentException $exception) {
        $message = 'Annulation refusée : date du jour invalide';
        $type = 'erreur';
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

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();
