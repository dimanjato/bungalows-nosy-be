<?php

declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Models\RemiseModel;
use function Bungalows\jourDuFormulaire;

final class RemiseController
{
    private RemiseModel $remises;

    public function __construct()
    {
        $this->remises = new RemiseModel(Base::ouvrir());
    }

    public function getRemises(): array
    {
        return $this->remises->getRemises();
    }

    public function getRemise(string $arrivee, string $depart, int $sejoursTermines = 0, ?bool $hauteSaison = null): ?array
    {
        $date = substr($arrivee, 0, 10);
        $nbNuits = count(Dates::nuits($arrivee, $depart));
        $saison = new SaisonController();
        $enHauteSaison = $hauteSaison ?? $saison->contientNuitHauteSaison($arrivee, $depart);
        $choisie = null;

        foreach ($this->remises->getRemisesActivesLe($date) as $remise) {
            if (!$this->estRemiseEligible($remise, $nbNuits, $sejoursTermines, $enHauteSaison)) {
                continue;
            }

            if ($choisie === null || $this->estRemisePlusAvantageuse($remise, $choisie)) {
                $choisie = $remise;
            }
        }

        return $choisie;
    }

    public function getRemiseParEmail(string $email, string $arrivee, string $depart, ?bool $hauteSaison = null): ?array
    {
        $clients = new ReservationController();
        $sejoursTermines = $clients->getNombreSejoursTermines($email, jourDuFormulaire());

        return $this->getRemise($arrivee, $depart, $sejoursTermines, $hauteSaison);
    }

    public function applyRemise(int $montant, ?array $remise): int
    {
        if ($remise === null) {
            return $montant;
        }

        $pourcentage = (int) $remise['pourcentage'];
        if ($pourcentage <= 0) {
            return $montant;
        }

        $reduction = intdiv($montant * $pourcentage + 50, 100);

        return $montant - $reduction;
    }

    private function estRemiseEligible(array $remise, int $nbNuits, int $sejoursTermines, bool $hauteSaison): bool
    {
        $libelle = strtolower((string) $remise['libelle']);

        if ($nbNuits >= 14 && str_contains($libelle, '14 nuits')) {
            return true;
        }

        if ($nbNuits >= 7 && str_contains($libelle, '7 nuits')) {
            return true;
        }

        if (!$hauteSaison && $sejoursTermines >= 5 && str_contains($libelle, '8 %')) {
            return true;
        }

        return !$hauteSaison && $sejoursTermines >= 2 && str_contains($libelle, '5 %');
    }

    private function estRemisePlusAvantageuse(array $candidate, array $courante): bool
    {
        $pourcentage = (int) $candidate['pourcentage'];
        $courant = (int) $courante['pourcentage'];

        if ($pourcentage !== $courant) {
            return $pourcentage > $courant;
        }

        return $this->estRemiseLongueDuree($candidate) && !$this->estRemiseLongueDuree($courante);
    }

    private function estRemiseLongueDuree(array $remise): bool
    {
        return str_contains(strtolower((string) $remise['libelle']), 'nuits');
    }
}
