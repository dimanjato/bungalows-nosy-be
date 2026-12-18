<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Base;
use Bungalows\Models\FermetureModel;

final class FermetureController
{
    private FermetureModel $fermetures;

    public function __construct()
    {
        $this->fermetures = new FermetureModel(Base::ouvrir());
    }

    public function getFermetures(): array
    {
        return $this->fermetures->getFermetures();
    }
}
