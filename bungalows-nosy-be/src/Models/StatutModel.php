<?php
declare(strict_types=1);

namespace Bungalows\Models;

use PDO;

final class StatutModel
{
    public function __construct(private PDO $db)
    {
    }

    public function getStatuts(): array
    {
        return $this->db->query('SELECT * FROM statut ORDER BY id')->fetchAll();
    }

    public function getStatutParLibelle(string $libelle): array|false
    {
        $requete = $this->db->prepare('SELECT * FROM statut WHERE libelle = :libelle');
        $requete->execute(['libelle' => $libelle]);

        return $requete->fetch();
    }
}
