<?php
declare(strict_types=1);

namespace Bungalows\Models;

use DateTimeImmutable;
use DateTimeZone;
use PDO;

final class ReservationModel
{
    private const NUITS_MAX = 30;
    private const FORMAT_DATE = 'Y-m-d';
    private const REGEX_DATE = '/^\d{4}-\d{2}-\d{2}$/D';

    public function __construct(private PDO $db)
    {
    }

    public function getReservationsAvecBungalow(): array
    {
        return $this->db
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
        $requete = $this->db->prepare(
            "SELECT * FROM reservation WHERE id_bungalow = :id_bungalow AND statut = 'CONFIRMEE' ORDER BY arrivee ASC"
        );
        $requete->execute(['id_bungalow' => $idBungalow]);

        return $requete->fetchAll();
    }

    public function getReservationsConfirmeesParEmail(string $email): array
    {
        $requete = $this->db->prepare(
            "SELECT * FROM reservation
             WHERE LOWER(TRIM(email)) = :email AND statut = 'CONFIRMEE'
             ORDER BY depart DESC, id DESC"
        );
        $requete->execute(['email' => $email]);

        return $requete->fetchAll();
    }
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
}