<?php
declare(strict_types=1);

namespace Bungalows\Models;

use PDO;

final class FermetureModel
{
    public function __construct(private PDO $db)
    {
    }

    public function getFermetures(): array
    {
        return $this->db
            ->query('SELECT * FROM fermeture ORDER BY debut, id')
            ->fetchAll();
    }

    public function getFermeturesParBungalow(int $idBungalow): array
    {
        $requete = $this->db->prepare(
            'SELECT * FROM fermeture WHERE id_bungalow = :id_bungalow ORDER BY debut, id'
        );
        $requete->execute(['id_bungalow' => $idBungalow]);

        return $requete->fetchAll();
    }
}
