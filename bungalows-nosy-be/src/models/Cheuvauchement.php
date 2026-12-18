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
