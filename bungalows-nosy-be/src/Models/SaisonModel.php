<?php
declare(strict_types=1);

namespace Bungalows\Models;

use PDO;

final class SaisonModel
{
    public function __construct(private PDO $db)
    {
    }

    public function getSaisons(): array
    {
        return $this->db
            ->query('SELECT * FROM saison ORDER BY dateDebut, id')
            ->fetchAll();
    }

    public function getSaisonLe(string $date): array|false
    {
        $requete = $this->db->prepare(
            'SELECT * FROM saison WHERE substr(:date, 6) BETWEEN dateDebut AND dateFin ORDER BY coefficient DESC, id LIMIT 1'
        );
        $requete->execute(['date' => $date]);

        return $requete->fetch();
    }
}
