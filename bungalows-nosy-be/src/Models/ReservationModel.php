<?php
declare(strict_types=1);

namespace Bungalows\Models;

use PDO;

final class ReservationModel
{
    public function __construct(private PDO $db)
    {
    }

    public function getReservationsAvecBungalow(): array
    {
        return $this->db
            ->query(
                'SELECT r.*, b.nom AS bungalow
                 FROM reservation r
                 JOIN bungalow b ON b.id = r.id_bungalow
                 ORDER BY r.arrivee, r.id'
            )
            ->fetchAll();
    }

    public function getReservationsConfirmeesParBungalow(int $idBungalow): array
    {
        $requete = $this->db->prepare(
            "SELECT * FROM reservation WHERE id_bungalow = :id_bungalow AND statut = 'CONFIRMEE' ORDER BY arrivee ASC"
        );
        $requete->execute(['id_bungalow' => $idBungalow]);

        return $requete->fetchAll();
    }

    public function getReservationsConfirmeesParEmail(string $email): array
    {
        $requete = $this->db->prepare(
            "SELECT * FROM reservation
             WHERE LOWER(TRIM(email)) = :email AND statut = 'CONFIRMEE'
             ORDER BY depart DESC, id DESC"
        );
        $requete->execute(['email' => $email]);

        return $requete->fetchAll();
    }
}
