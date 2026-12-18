<?php
declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\Base;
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

    public function reserver(
        int $idBungalow,
        string $arrivee,
        string $depart,
        int $adultes,
        int $enfants,
        string $email,
        string $nomClient,
        int $net,
        int $taxe,
        int $acompte,
        int $pourcentageRemise
    ): bool {
        $db = Base::ouvrir();            // PDO unique pour la transaction
        try {
            $db->beginTransaction();      // BEGIN IMMEDIATE
            $stmt = $db->prepare(
                "INSERT INTO reservation
                    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                     statut, net, taxe, verse, cree_le)
                 VALUES
                    (:idBungalow, :nomClient, :email, :arrivee, :depart, :adultes, :enfants,
                     'CONFIRMEE', :net, :taxe, :acompte, date('now'))"
            );

            $stmt->bindValue(':idBungalow',   $idBungalow,   PDO::PARAM_INT);
            $stmt->bindValue(':nomClient',    $nomClient,    PDO::PARAM_STR);
            $stmt->bindValue(':email',        $email,        PDO::PARAM_STR);
            $stmt->bindValue(':arrivee',      $arrivee,      PDO::PARAM_STR);
            $stmt->bindValue(':depart',       $depart,       PDO::PARAM_STR);
            $stmt->bindValue(':adultes',      $adultes,      PDO::PARAM_INT);
            $stmt->bindValue(':enfants',      $enfants,      PDO::PARAM_INT);
            $stmt->bindValue(':net',          $net,          PDO::PARAM_INT);
            $stmt->bindValue(':taxe',         $taxe,         PDO::PARAM_INT);
            $stmt->bindValue(':acompte',      $acompte,      PDO::PARAM_INT);

            $stmt->execute();
            $db->commit();                  // COMMIT
            return true;
        } catch (\Exception $e) {
            $db->rollBack();                // ROLLBACK en cas d'erreur
            return false;
        }
    }
}
