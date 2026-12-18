<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use InvalidArgumentException;
use PDO;

class CalculPrix
{
    public function __construct(private PDO $db) {}

    private function dateValide(string $texte): DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);

        if ($date === false || $date->format('Y-m-d') !== $texte) {
            throw new InvalidArgumentException("Date invalide : $texte");
        }

        return $date;
    }
    
    public function calculerRepas(int $couverts, string $dateDebut, string $dateFin): int
    {
        $debut = $this->dateValide($dateDebut);
        $fin = $this->dateValide($dateFin);

        if ($fin < $debut) {
            throw new InvalidArgumentException('La date de fin doit être égale ou postérieure à la date de début.');
        }

        $nombreJours = (int) $debut->diff($fin)->format('%a') + 1;

        return $couverts * $nombreJours;
    }

    public function calculerEcart(string $dateJour, string $dateDebut): int
    {
        $jour = $this->dateValide($dateJour);
        $debut = $this->dateValide($dateDebut);

        return (int) $jour->diff($debut)->format('%r%a');
    }

    public function calculerMontant(int $repas, int $prixDuMenu, int $ecart): int
    {
    $montant = $repas * $prixDuMenu;

    if ($ecart >= 2 && $ecart <= 4) {
        $montant += intdiv($montant * 10, 100);
    }

    if ($repas >= 100) {
        $montant -= intdiv($montant * 10, 100);
    }

    $reste = $montant % 100;

    if ($reste !== 0) {
        $montant += 100 - $reste;
    }

        return $montant;
    }
}