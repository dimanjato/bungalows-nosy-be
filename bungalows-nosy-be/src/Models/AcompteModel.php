<?php
declare(strict_types=1);

namespace Bungalows\Models;

use PDO;

final class AcompteModel
{
    public function __construct(private PDO $db)
    {
    }

    public function getAcomptes(): array
    {
        return $this->db->query('SELECT * FROM acompte ORDER BY "date", id')->fetchAll();
    }

    public function getAcompteLaPlusRecente(string $date): array|false
    {
        $requete = $this->db->prepare(
            'SELECT * FROM acompte WHERE "date" <= :date ORDER BY "date" DESC, id DESC LIMIT 1'
        );
        $requete->execute(['date' => $date]);

        return $requete->fetch();
    }
}
