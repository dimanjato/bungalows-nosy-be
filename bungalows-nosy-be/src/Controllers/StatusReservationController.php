<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Base;
use Bungalows\Models\StatusReservationModel;

final class StatusReservationController
{
    private StatusReservationModel $statutsReservations;

    public function __construct()
    {
        $this->statutsReservations = new StatusReservationModel(Base::ouvrir());
    }

    public function getStatutsReservations(): array
    {
        return $this->statutsReservations->getStatutsReservations();
    }

    public function getStatutsParReservation(int $idReservation): array
    {
        return $this->statutsReservations->getStatutsParReservation($idReservation);
    }
}
