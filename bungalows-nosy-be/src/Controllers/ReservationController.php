<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Base;
use Bungalows\Models\BungalowModel;
use Bungalows\Models\FermetureModel;
use Bungalows\Models\ReservationModel;
use Flight;
use function Bungalows\jourDuFormulaire;

final class ReservationController
{
    private BungalowModel $bungalows;
    private ReservationModel $reservations;
    private FermetureModel $fermetures;

    public function __construct()
    {
        $db = Base::ouvrir();
        $this->bungalows = new BungalowModel($db);
        $this->reservations = new ReservationModel($db);
        $this->fermetures = new FermetureModel($db);
    }

    /**
     * Affiche la page d'accueil et transmet les données attendues par la vue.
     */
    public function page(array $extra = []): void
    {
        Flight::render('accueil', $extra + [
            'bungalows' => $this->bungalows->tous(),
            'reservations' => $this->reservations->toutesAvecBungalow(),
            'jour' => jourDuFormulaire(),
            'saisie' => [],
            'resultat' => null,
            'message' => null,
        ]);
    }

    /** Lit les champs du formulaire de demande de séjour. */
    public function demande(): array
    {
        $d = Flight::request()->data;

        return [
            'id_bungalow' => (int) $d->id_bungalow,
            'nom_client' => trim((string) $d->nom_client),
            'email' => trim((string) $d->email),
            'arrivee' => (string) $d->arrivee,
            'depart' => (string) $d->depart,
            'adultes' => (int) $d->adultes,
            'enfants' => (int) $d->enfants,
        ];
    }

    private function isChevauchement(string $arrivee1, string $depart1, string $arriveeExistant2, string $departExistant2): bool
    {
        return $arrivee1 < $departExistant2 && $depart1 > $arriveeExistant2;
    }

    private function verifyFermeture(int $idBungalow, string $arrivee, string $depart): bool
    {
        foreach ($this->fermetures->pourBungalow($idBungalow) as $fermeture) {
            if ($this->isChevauchement($arrivee, $depart, $fermeture['debut'], $fermeture['fin'])) {
                return true;
            }
        }

        return false;
    }

    public function verifyReservation(int $idBungalow, string $arrivee, string $depart): bool
    {
        foreach ($this->reservations->confirmeesParBungalow($idBungalow) as $reservation) {
            if ($this->isChevauchement($arrivee, $depart, $reservation['arrivee'], $reservation['depart'])) {
                return true;
            }
        }

        if ($this->verifyFermeture($idBungalow, $arrivee, $depart)) {
            return true;
        }

        return false;
    }
}
