<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Models\TaxeModel;

final class TaxeController
{
    private const NOMBRE_MAX_NUITS_TAXEES = 7;

    private TaxeModel $taxes;

    public function __construct()
    {
        $this->taxes = new TaxeModel(Base::ouvrir());
    }

    public function getTaxes(): array
    {
        return $this->taxes->getTaxes();
    }

    public function getTaxeLaPlusRecente(string $date): ?array
    {
        $taxe = $this->taxes->getTaxeLaPlusRecente($date);

        return $taxe === false ? null : $taxe;
    }

    public function getTaxeSejour(int $adultes, string $arrivee, string $depart): int
    {
        $taxe = $this->getTaxeLaPlusRecente($arrivee);
        if ($taxe === null) {
            return 0;
        }

        $nuits = Dates::nuits($arrivee, $depart);
        $nuitsTaxees = min(count($nuits), self::NOMBRE_MAX_NUITS_TAXEES);

        return $adultes * (int) $taxe['montant'] * $nuitsTaxees;
    }
}
