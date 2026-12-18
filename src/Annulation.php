<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use InvalidArgumentException;
use PDO;

class Annulation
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

    public function calculerEcart(string $dateJour, string $DebutReservation): int
    {
        $jour = $this->dateValide($dateJour);
        $debut = $this->dateValide($DebutReservation);

        return (int) $jour->diff($debut)->format('%r%a');
    }

    public function annulerMontant(int $montant, int $ecart): ?int
    {
        if ($ecart < 0) {
            return null;
        }

        if ($ecart >= 7) {
            return intdiv($montant * 100, 100);
        }

        if ($ecart >= 3) {
            return intdiv($montant * 50, 100);
        }

        return 0;
    }

    public function annulerReservation(int $id, string $dateJour): array
    {
        $jour = $this->dateValide($dateJour);

        $stmt = $this->db->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $reservation = $stmt->fetch();

        if ($reservation === false) {
            return ['ok' => false, 'message' => 'Annulation refusée : numéro inconnu'];
        }

        if ($reservation['statut'] === 'annulee') {
            return ['ok' => false, 'message' => 'Annulation refusée : réservation déjà annulée'];
        }

        $ecart = $this->calculerEcart($jour->format('Y-m-d'), $reservation['date_debut']);
        $remboursement = $this->annulerMontant((int) $reservation['montant'], $ecart);

        if ($remboursement === null) {
            return ['ok' => false, 'message' => 'Annulation refusée : la réservation a déjà commencé'];
        }

        $update = $this->db->prepare('UPDATE reservations
            SET statut = :statut,
                date_annulation = :date_annulation,
                remboursement = :remboursement
            WHERE id = :id');
        $update->execute([
            ':statut' => 'annulee',
            ':date_annulation' => $jour->format('Y-m-d'),
            ':remboursement' => $remboursement,
            ':id' => $id,
        ]);

        return [
            'ok' => true,
            'message' => 'Annulation acceptée — remboursement : '
                . number_format($remboursement, 0, '', ' ') . ' Ar',
        ];
    }
}