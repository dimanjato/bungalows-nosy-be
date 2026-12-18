<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

use DateTimeImmutable;
use DateTimeZone;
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
            'bungalows' => $this->bungalows->getBungalows(),
            'reservations' => $this->reservations->getReservationsAvecBungalow(),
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

    private function estChevauchement(string $arrivee1, string $depart1, string $arriveeExistant2, string $departExistant2): bool
    {
        return $arrivee1 < $departExistant2 && $depart1 > $arriveeExistant2;
    }

    private function verifierChevauchementFermeture(int $idBungalow, string $arrivee, string $depart): bool
    {
        foreach ($this->fermetures->getFermeturesParBungalow($idBungalow) as $fermeture) {
            if ($this->estChevauchement($arrivee, $depart, $fermeture['debut'], $fermeture['fin'])) {
                return true;
            }
        }

        return false;
    }

    public function verifierDisponibiliteReservation(int $idBungalow, string $arrivee, string $depart): bool
    {
        foreach ($this->reservations->getReservationsConfirmeesParBungalow($idBungalow) as $reservation) {
            if ($this->estChevauchement($arrivee, $depart, $reservation['arrivee'], $reservation['depart'])) {
                return true;
            }
        }

        if ($this->verifierChevauchementFermeture($idBungalow, $arrivee, $depart)) {
            return true;
        }

        return false;
    }

    public function getNombreSejoursTermines(string $email, string $jour): int
    {
        $emailNormalise = strtolower(trim($email));
        $nombre = 0;

        foreach ($this->reservations->getReservationsConfirmeesParEmail($emailNormalise) as $reservation) {
            if ((string) $reservation['depart'] <= $jour) {
                $nombre++;
            }
        }

        return $nombre;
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

    public function annuler(): void
    {
        $d = Flight::request()->data;
        $idReservation = (int) ($d->id_reservation ?? $d->id ?? 0);

        $tz = new DateTimeZone(date_default_timezone_get() ?: 'Indian/Antananarivo');
        $jourSimule = trim((string) ($d->jour ?? ''));
        $dateAnnulation = $jourSimule !== '' ? $jourSimule : (string) jourDuFormulaire();

        $res = $this->reservations->annulerReservation($idReservation, $dateAnnulation, $tz);

        if (!$res['ok']) {
            $this->page([
                'jour' => $dateAnnulation,
                'resultat' => [
                    'erreurs' => $res['erreurs'],
                ],
            ]);
            return;
        }

        $donnees = $res['donnees'];
        $this->page([
            'jour' => $dateAnnulation,
            'message' => sprintf(
                'Réservation #%d annulée (%d%% de pénalité). Remboursement : %s Ar | Reste dû : %s Ar.',
                $donnees['id'],
                $donnees['taux_penalite_pct'],
                number_format((int) $donnees['remboursement'], 0, ',', ' '),
                number_format((int) $donnees['reste_du'], 0, ',', ' ')
            ),
            'resultat' => [
                'lignes' => [
                    ['Statut', (string) $donnees['statut']],
                    ['Jours avant arrivée', (string) $donnees['jours_avant_arrivee']],
                    ['Arrivée haute saison (R14)', $donnees['arrivee_haute_saison'] ? 'Oui (seuils x2)' : 'Non'],
                    ['Taux de pénalité (R13)', $donnees['taux_penalite_pct'] . ' %'],
                    ['Pénalité', number_format((int) $donnees['penalite'], 0, ',', ' ') . ' Ar'],
                    ['Remboursement', number_format((int) $donnees['remboursement'], 0, ',', ' ') . ' Ar'],
                    ['Reste dû', number_format((int) $donnees['reste_du'], 0, ',', ' ') . ' Ar'],
                    ['Date d\'annulation', (string) $donnees['annulee_le']],
                ],
                'reservable' => false,
            ],
        ]);
    }
}