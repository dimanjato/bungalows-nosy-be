<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Models\SaisonModel;

final class SaisonController
{
    private SaisonModel $saisons;

    public function __construct()
    {
        $this->saisons = new SaisonModel(Base::ouvrir());
    }

    public function getSaisons(): array
    {
        return $this->saisons->getSaisons();
    }

    public function getSaisonLe(string $date): ?array
    {
        $saison = $this->saisons->getSaisonLe($date);

        return $saison === false ? null : $saison;
    }

    public function estHauteSaison(string $date): bool
    {
        $saison = $this->getSaisonLe($date);

        return $saison !== null && $saison['libelle'] === 'HAUTE';
    }

    public function contientNuitHauteSaison(string $arrivee, string $depart): bool
    {
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            if ($this->estHauteSaison($nuit)) {
                return true;
            }
        }

        return false;
    }
}
