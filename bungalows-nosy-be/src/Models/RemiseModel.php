<?php
declare(strict_types=1);

namespace Bungalows\Models;

use PDO;

final class RemiseModel
{
    public function __construct(private PDO $db)
    {
    }

    public function getRemises(): array
    {
        return $this->db->query('SELECT * FROM remise ORDER BY pourcentage DESC, id')->fetchAll();
    }

    public function getRemisesActivesLe(string $date): array
    {
        $requete = $this->db->prepare(
            'SELECT * FROM remise WHERE dateDebut <= :date AND dateFin >= :date ORDER BY pourcentage DESC, id'
        );
        $requete->execute(['date' => $date]);

        return $requete->fetchAll();
    }
}
