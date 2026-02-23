<?php

namespace App\Services;

class FooService
{
    public function __construct(
        private readonly BarService $service,
    ) {
        echo 'FooService instantiated.' . PHP_EOL;
    }

    public function execute(): void
    {
        echo 'Executing FooService...' . PHP_EOL;

        $this->service->execute();
    }
}
