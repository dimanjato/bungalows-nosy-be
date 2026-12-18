<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

use DateTimeImmutable;
use DateTimeZone;
use Bungalows\Base;
use Bungalows\Models\BungalowModel;
use Bungalows\Models\ReservationModel;
use Flight;
use function Bungalows\jourDuFormulaire;

final class ReservationController
{
    private BungalowModel $bungalows;
    private ReservationModel $reservations;

    public function __construct()
    {
        $db = Base::ouvrir();
        $this->bungalows = new BungalowModel($db);
        $this->reservations = new ReservationModel($db);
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

    public function devis(): void
    {
        $saisie = $this->demande();
        $bungalow = $this->bungalows->parId($saisie['id_bungalow']);

        if ($bungalow === null) {
            $this->page([
                'saisie' => $saisie,
                'resultat' => [
                    'erreurs' => ['Bungalow introuvable.'],
                ],
            ]);
            return;
        }

        $tz = new DateTimeZone(date_default_timezone_get() ?: 'Indian/Antananarivo');
        $jourSimule = trim((string) (Flight::request()->data->jour ?? ''));
        $jourStr = $jourSimule !== '' ? $jourSimule : (string) jourDuFormulaire();
        $aujourdHui = DateTimeImmutable::createFromFormat('!Y-m-d', $jourStr, $tz) ?: null;

        $erreurs = $this->reservations->validerDemande(
            $saisie['arrivee'],
            $saisie['depart'],
            $saisie['adultes'],
            $saisie['enfants'],
            (int) $bungalow['capacite'],
            $aujourdHui
        );

        if ($erreurs !== []) {
            $this->page([
                'jour' => $jourStr,
                'saisie' => $saisie,
                'resultat' => [
                    'erreurs' => $erreurs,
                ],
            ]);
            return;
        }

        $tarif = $this->reservations->calculerTarificationBase(
            (int) $bungalow['prix_base'],
            $saisie['arrivee'],
            $saisie['depart'],
            $tz
        );

        if ($tarif['erreurs'] !== []) {
            $this->page([
                'jour' => $jourStr,
                'saisie' => $saisie,
                'resultat' => [
                    'erreurs' => $tarif['erreurs'],
                ],
            ]);
            return;
        }

        $this->page([
            'jour' => $jourStr,
            'saisie' => $saisie,
            'resultat' => [
                'lignes' => [
                    ['Bungalow', $bungalow['nom']],
                    ['Nombre de nuits', (string) $tarif['nuits']],
                    ['Sous-total (avant remises)', number_format($tarif['sous_total'], 0, ',', ' ') . ' Ar'],
                ],
                'detail' => $tarif['detail'],
                'reservable' => false,
            ],
        ]);
    }
}