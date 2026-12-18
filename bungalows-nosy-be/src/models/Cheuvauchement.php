<?php

function getReservationsConfirmeeByBungalow(PDO $pdo, int $idBungalow): array
{
    $sql = "SELECT * FROM reservation WHERE id_bungalow = :id_bungalow ORDER BY arrivee 
    WHERE statut LIKE 'CONFIRMEE' ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'id_bungalow' => $idBungalow
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function isChevauchement(string $arrivee1, string $depart1, string $arriveeExistant2, string $departExistant2): bool
{
    return $arrivee1 < $departExistant2 && $depart1 > $arriveeExistant2;
}

function verifyReservation(PDO $pdo, int $idBungalow, string $arrivee, string $depart): bool
{
    $reservations = getReservationsConfirmeeByBungalow($pdo, $idBungalow);

    foreach ($reservations as $reservation) {
        if (isChevauchement($arrivee, $depart, $reservation['arrivee'], $reservation['depart'])) {
            return true;
        }
    }

    if (verifyFermeture($pdo, $idBungalow, $arrivee, $depart)) {
        return true;
    }

    return false;
}

function verifyFermeture(PDO $pdo, int $idBungalow, string $arrivee, string $depart): bool
{
    $sql = "SELECT debut, fin FROM fermeture WHERE id_bungalow = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $idBungalow]);

    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $fermeture) {
        if (isChevauchement($arrivee, $depart, $fermeture['debut'], $fermeture['fin'])) {
            return true;
        }
    }

    return false;
}
