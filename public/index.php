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

public function enregistrer( string $client , $menu , $couverts, $date_debut,$date_fin,$date_jour): void
{
    $sql = "insert into reservation values(client,menu,couverts,date_debut,date_fin,montant,status,date_reservation,date_annulation)
        values (?,?,?,?,?,0,?,?,?)";
    if ($client != null) {
        
    }
} 


Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();   
    $donnees = Flight::request()->data->getData();
    
    Flight::render('accueil',[
    'client'
]);

});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).

Flight::start();
