<?php
declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\Base;
use DateTimeImmutable;
use DateTimeZone;
use PDO;

final class ReservationModel
{
    private const NUITS_MAX = 30;
    private const FORMAT_DATE = 'Y-m-d';
    private const REGEX_DATE = '/^\d{4}-\d{2}-\d{2}$/D';

    public function __construct()
    {
    }

public function getReservationsAvecBungalow(): array
{
    $db = Base::ouvrir();
    return $db
        ->query(
            'SELECT r.*, b.nom AS bungalow
             FROM reservation r
             JOIN bungalow b ON b.id = r.id_bungalow
             ORDER BY r.arrivee, r.id'
        )
        ->fetchAll();
}


public function getReservationsConfirmeesParBungalow(int $idBungalow): array
{
    $db = Base::ouvrir();
    $requete = $db->prepare(
        "SELECT * FROM reservation WHERE id_bungalow = :id_bungalow AND statut = 'CONFIRMEE' ORDER BY arrivee ASC"
    );
    $requete->execute(['id_bungalow' => $idBungalow]);

    return $requete->fetchAll();
}

    public function reserver(
        int $idBungalow,
        string $arrivee,
        string $depart,
        int $adultes,
        int $enfants,
        string $email,
        string $nomClient,
        int $net,
        int $taxe,
        int $acompte,
        int $pourcentageRemise
    ): bool {
        $db = Base::ouvrir();
        try {
            $db->exec('BEGIN IMMEDIATE');

            if ($this->estIndisponible($db, $idBungalow, $arrivee, $depart)) {
                $db->exec('ROLLBACK');
                return false;
            }

            $stmt = $db->prepare(
                "INSERT INTO reservation
                    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                     statut, net, taxe, verse, cree_le)
                 VALUES
                    (:idBungalow, :nomClient, :email, :arrivee, :depart, :adultes, :enfants,
                     'CONFIRMEE', :net, :taxe, :acompte, date('now'))"
            );

            $stmt->bindValue(':idBungalow',   $idBungalow,   PDO::PARAM_INT);
            $stmt->bindValue(':nomClient',    $nomClient,    PDO::PARAM_STR);
            $stmt->bindValue(':email',        $email,        PDO::PARAM_STR);
            $stmt->bindValue(':arrivee',      $arrivee,      PDO::PARAM_STR);
            $stmt->bindValue(':depart',       $depart,       PDO::PARAM_STR);
            $stmt->bindValue(':adultes',      $adultes,      PDO::PARAM_INT);
            $stmt->bindValue(':enfants',      $enfants,      PDO::PARAM_INT);
            $stmt->bindValue(':net',          $net,          PDO::PARAM_INT);
            $stmt->bindValue(':taxe',         $taxe,         PDO::PARAM_INT);
            $stmt->bindValue(':acompte',      $acompte,      PDO::PARAM_INT);

            $stmt->execute();
            $db->exec('COMMIT');
            return true;
        } catch (\Throwable $e) {
            try {
                $db->exec('ROLLBACK');
            } catch (\Throwable $ignored) {
            }
            return false;
        }
    }

    private function estIndisponible(PDO $db, int $idBungalow, string $arrivee, string $depart): bool
    {
        $requete = $db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE id_bungalow = :id_bungalow
               AND statut = 'CONFIRMEE'
               AND arrivee < :depart
               AND depart > :arrivee"
        );
        $requete->execute([
            'id_bungalow' => $idBungalow,
            'arrivee' => $arrivee,
            'depart' => $depart,
        ]);

        if ((int) $requete->fetchColumn() > 0) {
            return true;
        }

        $requete = $db->prepare(
            "SELECT COUNT(*) FROM fermeture
             WHERE id_bungalow = :id_bungalow
               AND debut < :depart
               AND fin > :arrivee"
        );
        $requete->execute([
            'id_bungalow' => $idBungalow,
            'arrivee' => $arrivee,
            'depart' => $depart,
        ]);

        return (int) $requete->fetchColumn() > 0;
    }

    /**
     * Valide les règles R1 (dates), R3 (capacité) et R4 (adultes et durée max 30 nuits).
     * Retourne un tableau de messages d'erreur (vide si tout est valide).
     *
     * @return string[]
     */
    public function validerDemande(
        string $dateArriveeStr,
        string $dateDepartStr,
        int $adultes,
        int $enfants,
        int $capaciteBungalow,
        ?DateTimeImmutable $aujourdHui = null
    ): array {
        $erreurs = [];
        $timezone = new DateTimeZone(date_default_timezone_get() ?: 'Indian/Antananarivo');
        $refAujourdHui = ($aujourdHui ?? new DateTimeImmutable('now', $timezone))->setTime(0, 0, 0);

        // --- R1 : Dates ---
        $arrivee = $this->parserDateValide($dateArriveeStr, $timezone);
        if ($arrivee === null) {
            $erreurs[] = "La date d'arrivée est invalide (format attendu : AAAA-MM-JJ).";
        } elseif ($arrivee < $refAujourdHui) {
            $erreurs[] = "La date d'arrivée ne peut pas être dans le passé.";
        }

        $depart = $this->parserDateValide($dateDepartStr, $timezone);
        if ($depart === null) {
            $erreurs[] = "La date de départ est invalide (format attendu : AAAA-MM-JJ).";
        }

        if ($arrivee !== null && $depart !== null) {
            if ($depart <= $arrivee) {
                $erreurs[] = "La date de départ doit être postérieure à la date d'arrivée.";
            } else {
                // --- R4 : Durée maximale (30 nuits) ---
                $nuits = (int) $arrivee->diff($depart)->days;
                if ($nuits > self::NUITS_MAX) {
                    $erreurs[] = sprintf(
                        "La durée du séjour (%d nuits) dépasse le maximum autorisé (%d nuits).",
                        $nuits,
                        self::NUITS_MAX
                    );
                }
            }
        }

        // --- R4 : Au moins 1 adulte ---
        if ($adultes < 1) {
            $erreurs[] = "Au moins un adulte est requis pour effectuer une demande.";
        }

        if ($enfants < 0) {
            $erreurs[] = "Le nombre d'enfants ne peut pas être négatif.";
        }

        // --- R3 : Capacité du bungalow (2 enfants = 1 place, arrondi supérieur) ---
        if ($adultes >= 0 && $enfants >= 0) {
            $placesOccupees = $adultes + intdiv($enfants + 1, 2);
            if ($placesOccupees > $capaciteBungalow) {
                $erreurs[] = sprintf(
                    "La capacité du bungalow (%d places) est insuffisante : %d place(s) occupée(s) (%d adulte(s), %d enfant(s)).",
                    $capaciteBungalow,
                    $placesOccupees,
                    $adultes,
                    $enfants
                );
            }
        }

        return $erreurs;
    }

    private function parserDateValide(string $dateStr, DateTimeZone $timezone): ?DateTimeImmutable
    {
        if (preg_match(self::REGEX_DATE, $dateStr) !== 1) {
            return null;
        }

        $date = DateTimeImmutable::createFromFormat('!' . self::FORMAT_DATE, $dateStr, $timezone);
        if ($date === false || $date->format(self::FORMAT_DATE) !== $dateStr) {
            return null;
        }

        return $date->setTime(0, 0, 0);
    }

    /**
     * Calcule la tarification de base nuit par nuit en entiers (sans float)
     * et vérifie les durées minimales (R5, R6, R7).
     *
     * @return array{
     *   nuits: int,
     *   sous_total: int,
     *   detail: array<int, array{0: string, 1: int}>,
     *   a_haute_saison: bool,
     *   a_noel_nouvel_an: bool,
     *   min_nuits: int,
     *   erreurs: string[]
     * }
     */
    public function calculerTarificationBase(
        int $prixBase,
        string $arriveeStr,
        string $departStr,
        ?DateTimeZone $tz = null
    ): array {
        $zone = $tz ?? new DateTimeZone(date_default_timezone_get() ?: 'Indian/Antananarivo');
        $arrivee = DateTimeImmutable::createFromFormat('!' . self::FORMAT_DATE, $arriveeStr, $zone);
        $depart = DateTimeImmutable::createFromFormat('!' . self::FORMAT_DATE, $departStr, $zone);

        if (!$arrivee instanceof DateTimeImmutable || !$depart instanceof DateTimeImmutable) {
            return [
                'nuits' => 0,
                'sous_total' => 0,
                'detail' => [],
                'a_haute_saison' => false,
                'a_noel_nouvel_an' => false,
                'min_nuits' => 1,
                'erreurs' => ['Dates invalides pour le calcul tarifaire.'],
            ];
        }

        $arrivee = $arrivee->setTime(0, 0, 0);
        $depart = $depart->setTime(0, 0, 0);

        $detail = [];
        $sousTotal = 0;
        $nbNuits = 0;
        $aHauteSaison = false;
        $aNoelNouvelAn = false;

        $courant = $arrivee;
        while ($courant < $depart) {
            $nbNuits++;

            // R5 : déterminer la saison et repérer Noël / Nouvel An
            [$saisonLabel, $coeffSaisonPct, $estHauteSaison, $estNoelNouvelAn] =
                $this->analyserPeriodeNuit($courant);

            if ($estHauteSaison) {
                $aHauteSaison = true;
            }
            if ($estNoelNouvelAn) {
                $aNoelNouvelAn = true;
            }

            // R6 : jour de la semaine (5 = vendredi, 6 = samedi en format ISO 'N')
            $jourIso = (int) $courant->format('N');
            $estWeekend = ($jourIso === 5 || $jourIso === 6);
            $coeffWeekendPct = $estWeekend ? 120 : 100; // +20 % les vendredis et samedis

            // Calcul 100 % entier (sans float) :
            // On applique d'abord le coefficient saisonnier, puis la majoration week-end.
            $prixApresSaison = intdiv($prixBase * $coeffSaisonPct, 100);
            $prixNuit = intdiv($prixApresSaison * $coeffWeekendPct, 100);

            $sousTotal += $prixNuit;

            $libelleNuit = sprintf(
                '%s (%s, %s%s)',
                $courant->format('Y-m-d'),
                $courant->format('D'),
                $saisonLabel,
                $estWeekend ? ', +20% WE' : ''
            );
            $detail[] = [$libelleNuit, $prixNuit];

            $courant = $courant->modify('+1 day');
        }

        // R7 : durées minimales (5 nuits Noël/Nouvel An, 3 nuits haute saison, 1 nuit sinon)
        $minNuits = 1;
        if ($aNoelNouvelAn) {
            $minNuits = 5;
        } elseif ($aHauteSaison) {
            $minNuits = 3;
        }

        $erreurs = [];
        if ($nbNuits < $minNuits) {
            $erreurs[] = sprintf(
                'Durée insuffisante : %d nuit(s) demandée(s), %d nuit(s) minimum exigée(s) pour cette période.',
                $nbNuits,
                $minNuits
            );
        }

        return [
            'nuits' => $nbNuits,
            'sous_total' => $sousTotal,
            'detail' => $detail,
            'a_haute_saison' => $aHauteSaison,
            'a_noel_nouvel_an' => $aNoelNouvelAn,
            'min_nuits' => $minNuits,
            'erreurs' => $erreurs,
        ];
    }

    /**
     * Identifie la saison d'une nuit donnée.
     * Adapte les bornes MM-DD et les coefficients en pourcentage selon les règles exactes du sujet.
     *
     * @return array{0: string, 1: int, 2: bool, 3: bool}
     */
    private function analyserPeriodeNuit(DateTimeImmutable $nuit): array
    {
        $mmdd = $nuit->format('m-d');

        // Repérage Noël / Nouvel An (ex. du 20 déc. au 5 janv.) : à caler sur ton sujet
        $estNoelNouvelAn = ($mmdd >= '12-20' || $mmdd <= '01-05');

        $mois = (int) $nuit->format('n');
        if ($estNoelNouvelAn || in_array($mois, [7, 8], true)) {
            return ['Haute saison', 120, true, $estNoelNouvelAn];
        }
        if (in_array($mois, [4, 5, 6, 9, 10, 11], true)) {
            return ['Moyenne saison', 100, false, $estNoelNouvelAn];
        }

        return ['Basse saison', 100, false, $estNoelNouvelAn];
    }

    public function getReservationsConfirmeesParEmail(string $email): array
    {
        $db = Base::ouvrir();

        $requete = $db->prepare(
            "SELECT * FROM reservation
             WHERE LOWER(TRIM(email)) = :email AND statut = 'CONFIRMEE'
             ORDER BY depart DESC, id DESC"
        );
        $requete->execute(['email' => strtolower(trim($email))]);

        return $requete->fetchAll();
    }
}