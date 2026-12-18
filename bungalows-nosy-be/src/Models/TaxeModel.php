<?php
declare(strict_types=1);

namespace Bungalows\Models;

use PDO;

final class TaxeModel
{
    public function __construct(private PDO $db)
    {
    }

    public function getTaxes(): array
    {
        return $this->db->query('SELECT * FROM taxe ORDER BY "date", id')->fetchAll();
    }

    public function getTaxeLaPlusRecente(string $date): array|false
    {
        $requete = $this->db->prepare(
            'SELECT * FROM taxe WHERE "date" <= :date ORDER BY "date" DESC, id DESC LIMIT 1'
        );
        $requete->execute(['date' => $date]);

        return $requete->fetch();
    }
}
