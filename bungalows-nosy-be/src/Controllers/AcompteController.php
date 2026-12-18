<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Models\AcompteModel;
use function Bungalows\jourDuFormulaire;

final class AcompteController
{
    private AcompteModel $acompteModel;

    public function __construct()
    {
        $db = Base::ouvrir();
        $this->acompteModel = new AcompteModel($db);
    }

    public function getAcompte(int $net, string $arrivee, string $jour = ''): int
    {
        if ($net <= 0) {
            return 0;
        }

        $jour = $jour !== '' ? $jour : jourDuFormulaire();
        $regle = $this->acompteModel->getAcompteLaPlusRecente($jour);

        if ($regle === false) {
            $taux = 30;
            $arrondi = 1000;
            $delai = 7;
        } else {
            $taux = (int) $regle['taux'];
            $arrondi = (int) $regle['arrondi'];
            $delai = (int) $regle['delai_jours'];
        }

        if (Dates::ecartJours($jour, $arrivee) < $delai) {
            return $net;
        }

        $acompte = intdiv(
            $net * $taux + $arrondi * 100 - 1,
            $arrondi * 100
        ) * $arrondi;

        return min($acompte, $net);
    }

    public function estArriveeProche(string $arrivee, string $jour = ''): bool
    {
        $jour = $jour !== '' ? $jour : jourDuFormulaire();

        $regle = $this->acompteModel->getAcompteLaPlusRecente($jour);

        if ($regle === false) {
            return Dates::ecartJours($jour, $arrivee) < 7;
        }

        return Dates::ecartJours($jour, $arrivee) < (int) $regle['delai_jours'];
    }
}
