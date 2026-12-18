<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Base;
use Bungalows\Models\RemiseReservationModel;

final class RemiseReservationController
{
    private RemiseReservationModel $remisesReservations;

    public function __construct()
    {
        $this->remisesReservations = new RemiseReservationModel(Base::ouvrir());
    }

    public function getRemisesReservations(): array
    {
        return $this->remisesReservations->getRemisesReservations();
    }

    public function getRemisesParReservation(int $idReservation): array
    {
        return $this->remisesReservations->getRemisesParReservation($idReservation);
    }
}
