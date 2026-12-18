<?php
function isChevauchement(string $arrivee1, string $depart1, string $arriveeExistant2, string $departExistant2): bool
{
    return $arrivee1 < $departExistant2 && $depart1 > $arriveeExistant2;
}
