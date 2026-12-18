<?php
declare(strict_types=1);

namespace Bungalows\Controllers;

use Bungalows\Base;
use Bungalows\Models\BungalowModel;

final class BungalowController
{
    private BungalowModel $bungalows;

    public function __construct()
    {
        $this->bungalows = new BungalowModel(Base::ouvrir());
    }

    public function getBungalows(): array
    {
        return $this->bungalows->getBungalows();
    }
}
