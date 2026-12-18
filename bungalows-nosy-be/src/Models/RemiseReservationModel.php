<?php
declare(strict_types=1);

namespace Bungalows\Models;

use PDO;

final class RemiseReservationModel
{
    public function __construct(private PDO $db)
    {
    }

    public function getRemisesReservations(): array
    {
        return $this->db->query('SELECT * FROM remise_reservation ORDER BY "date", id')->fetchAll();
    }

    public function getRemisesParReservation(int $idReservation): array
    {
        $requete = $this->db->prepare(
            'SELECT * FROM remise_reservation WHERE id_reservation = :id_reservation ORDER BY "date", id'
        );
        $requete->execute(['id_reservation' => $idReservation]);

        return $requete->fetchAll();
    }
}
