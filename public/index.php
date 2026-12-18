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

public function verifie_reservation(string $client ,string $menus ,string $couverts,string $date_debut,string $date_fin,string $date_jour): bool
{
   $pdo = Database::connexion();

    ///Pour le cas R1
        $trimClient = trim($client);
        $R1Client = mb_strlen($trimClient);

        $sqlMenu = "SELECT * from menus where  code = ? ";
        $menu = $pdo->prepare($sqlMenu);
        $menu->execute([$menus]);
        $R1Menu = $menu->fetch();
        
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

        $bool = false;
        $R1 = false;
        $R2 = false;
        $R3 = false;
        $R4 = false;
                ////R1
        if ($R1Menu != null && (1 <= $R1Client && $R1Client <= 40 ) && (1 <= $couverts && $couverts <= 50)) {
            $R1 =  true;

            }
            elseif ($dateDebut != false && $dateFin != false && $dateJour != false &&
            $errDebut == false && $errFin == false && $errJour == null
            ) {
                $R2 =  true;
            }

            if ($R1 == true && $R2 == true && $R3 ==  true && $R4 == true) {
                $bool =  true;
            }
            return $bool;
 }

public function enregistrer( string $client ,string $menus ,string $couverts,string $date_debut,string $date_fin,string $date_jour): void
{
    $pdo = Database::connexion();
    $sql ="INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation, date_annulation)
        VALUES (?, ?, ?, ?, ?, 0, 'confirmee', ?)";
    $save = $pdo->prepare($sql);
    $save->execute([$client,$menus,$couverts,$date_debut,$date_fin,$date_jour]);     
} 


//Flight::route('POST /reserver', function () {
//    $pdo = Database::connexion();   
//    $donnees = Flight::request()->data->getData();
//    
//    Flight::render('accueil',[
//    'client'
//]);
//
//});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();
