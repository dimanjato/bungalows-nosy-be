<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Base;
use Bungalows\Models\TarifModel;

final class TarifController
{
    private TarifModel $tarifs;

    public function __construct()
    {
        $this->tarifs = new TarifModel(Base::ouvrir());
    }

    public function getTarifs(): array
    {
        return $this->tarifs->getTarifs();
    }

    public function getTarifActifLe(string $date): ?array
    {
        $tarif = $this->tarifs->getTarifActifLe($date);

        return $tarif === false ? null : $tarif;
    }
}
