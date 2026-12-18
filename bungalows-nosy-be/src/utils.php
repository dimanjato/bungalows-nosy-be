<?php
declare(strict_types=1);

namespace Bungalows;

use Flight;

/** Date du jour du formulaire (simulation), ou date réelle par défaut. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);

    return $jour !== '' ? $jour : date('Y-m-d');
}
