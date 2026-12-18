<?php
declare(strict_types=1);

namespace Bungalows\Models;

use PDO;

final class StatusReservationModel
{
    public function __construct(private PDO $db)
    {
    }

    public function getStatutsReservations(): array
    {
        return $this->db->query('SELECT * FROM status_reservation ORDER BY "date", id')->fetchAll();
    }

    public function getStatutsParReservation(int $idReservation): array
    {
        $requete = $this->db->prepare(
            'SELECT * FROM status_reservation WHERE id_reservation = :id_reservation ORDER BY "date", id'
        );
        $requete->execute(['id_reservation' => $idReservation]);

        return $requete->fetchAll();
    }
}
