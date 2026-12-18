<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Base;
use Bungalows\Models\StatutModel;

final class StatutController
{
    private StatutModel $statuts;

    public function __construct()
    {
        $this->statuts = new StatutModel(Base::ouvrir());
    }

    public function getStatuts(): array
    {
        return $this->statuts->getStatuts();
    }

    public function getStatutParLibelle(string $libelle): ?array
    {
        $statut = $this->statuts->getStatutParLibelle($libelle);

        return $statut === false ? null : $statut;
    }
}
