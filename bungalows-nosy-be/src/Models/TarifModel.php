<?php
declare(strict_types=1);

namespace Bungalows\Models;

use PDO;

final class TarifModel
{
    public function __construct(private PDO $db)
    {
    }

    public function getTarifs(): array
    {
        return $this->db->query('SELECT * FROM tarif ORDER BY "date", id')->fetchAll();
    }

    public function getTarifActifLe(string $date): array|false
    {
        $requete = $this->db->prepare(
            'SELECT * FROM tarif WHERE "date" <= :date ORDER BY "date" DESC, id DESC LIMIT 1'
        );
        $requete->execute(['date' => $date]);

        return $requete->fetch();
    }
}
