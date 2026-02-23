<?php

namespace App\Services;

class BarService
{
    public function __construct(

    ) {
        echo 'BarService instantiated.' . PHP_EOL;
    }

    public function execute(): void
    {
        echo 'Executing BarService...' . PHP_EOL;
    }
}
