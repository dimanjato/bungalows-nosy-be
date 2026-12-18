<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Controllers\ReservationController;
use function Bungalows\jourDuFormulaire;

Flight::set('flight.views.path', __DIR__ . '/../app/views');
require_once __DIR__ . '/../src/utils.php';

$reservationController = new ReservationController();
Flight::route('GET /', [$reservationController, 'page']);

Flight::post('/reserver', [ReservationController::class, 'reserver']);

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::start();
