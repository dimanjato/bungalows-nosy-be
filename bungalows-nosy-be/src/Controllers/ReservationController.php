<?php

declare(strict_types=1);

namespace Bungalows\Controllers;

use DateTimeImmutable;
use DateTimeZone;
use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Controllers\RemiseController;
use Bungalows\Controllers\TaxeController;
use Bungalows\Controllers\AcompteController;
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
        $this->reservations = new ReservationModel();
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

    public function reserver(): void
    {
        $d = Flight::request()->data;

        $idBungalow   = (int) $d->id_bungalow;
        $arrivee      = (string) $d->arrivee;
        $depart       = (string) $d->depart;
        $adultes      = (int) $d->adultes;
        $enfants      = (int) $d->enfants;
        $email        = trim((string) $d->email);
        $nomClient    = trim((string) $d->nom_client);

        // 1. Vérifier la disponibilité
        if (!$this->verifierDisponibiliteReservation($idBungalow, $arrivee, $depart)) {
            Flight::json(['ok' => false, 'message' => 'Séjour indisponible']);
            return;
        }

        // 2. Calculer le nombre de nuits
        $nuits = count(Dates::nuits($arrivee, $depart));

        // 3. Récupérer le prix de base du bungalow (simple exemple)
        // On suppose ici que le prix par nuit est stocké dans la base bungalow.
        // Pour l'instant, on utilise un montant fixe en attendant le vrai calcul.
        $sousTotal = 200000; // exemple : 200 000 Ar pour le séjour

        // 4. Calculer la remise (longue durée + fidélité + haute saison)
        $remiseCtrl = new RemiseController();
        $remise     = $remiseCtrl->getRemise($arrivee, $depart, 0, null);
        $pourcentage = $remise['pourcentage'] ?? 0;

        // 5. Calculer la taxe de séjour (adultes, 7 premières nuits)
        $taxeCtrl = new TaxeController();
        $taxe = $taxeCtrl->getTaxeSejour($adultes, $arrivee, $depart); // int

        // 6. Calculer le net et l’acompte
        $remiseAppliquée = (new RemiseController())->applyRemise($sousTotal, $remise);
        $net = $sousTotal - $remiseAppliquée;

        $acompteCtrl = new AcompteController();
        $acompte = $acompteCtrl->getAcompte($net, $arrivee); // utilise la règle stockée en base

        // 7. Insérer la réservation via le modèle
        $modele = new ReservationModel();
        $ok = $modele->reserver($idBungalow, $arrivee, $depart, $adultes, $enfants, $email, $nomClient, $net, $taxe, $acompte, $pourcentage);

        Flight::json([
            'ok'        => $ok,
            'message'   => $ok ? 'Réservation confirmée' : 'Échec de la réservation',
        ]);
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

        if ($this->verifierDisponibiliteReservation($saisie['id_bungalow'], $saisie['arrivee'], $saisie['depart'])) {
            $this->page([
                'jour' => $jourStr,
                'saisie' => $saisie,
                'resultat' => [
                    'erreurs' => ['Le bungalow est indisponible pour ces dates.'],
                ],
            ]);
            return;
        }

        $sejoursTermines = $this->getNombreSejoursTermines($saisie['email'], $jourStr);
        $remiseCtrl = new RemiseController();
        $remise = $remiseCtrl->getRemise($saisie['arrivee'], $saisie['depart'], $sejoursTermines, $tarif['a_haute_saison']);
        $net = $remiseCtrl->applyRemise($tarif['sous_total'], $remise);

        $taxeCtrl = new TaxeController();
        $taxe = $taxeCtrl->getTaxeSejour($saisie['adultes'], $saisie['arrivee'], $saisie['depart']);

        $acompteCtrl = new AcompteController();
        $acompte = $acompteCtrl->getAcompte($net, $saisie['arrivee'], $jourStr);

        $total = $net + $taxe;
        $montantRemise = $tarif['sous_total'] - $net;
        $libelleRemise = $remise === null
            ? 'Aucune'
            : sprintf('%s (%d %%) : -%s', $remise['libelle'], (int) $remise['pourcentage'], number_format($montantRemise, 0, ',', ' ') . ' Ar');

        $this->page([
            'jour' => $jourStr,
            'saisie' => $saisie,
            'resultat' => [
                'lignes' => [
                    ['Bungalow', $bungalow['nom']],
                    ['Nombre de nuits', $tarif['nuits']],
                    ['Sous-total (avant remises)', $tarif['sous_total']],
                    ['Remise', $libelleRemise],
                    ['Net (après remise)', $net],
                    ['Taxe de séjour', $taxe],
                    ['Total (net + taxe)', $total],
                    ['Acompte à verser', $acompte],
                ],
                'detail' => $tarif['detail'],
                'reservable' => true,
            ],
        ]);
    }
}
