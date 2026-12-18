<?php
declare(strict_types=1);

namespace Bungalows\Models;

use PDO;

final class BungalowModel
{
    public function __construct(private PDO $db)
    {
    }

    public function getBungalows(): array
    {
        return $this->db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll();
    }

    public function parId(int $id): ?array
    {
        $requete = $this->db->prepare('SELECT * FROM bungalow WHERE id = :id');
        $requete->execute(['id' => $id]);
        $bungalow = $requete->fetch();

        return $bungalow === false ? null : $bungalow;
    }
}
