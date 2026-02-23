<?php

namespace App\Services;

class OtherService
{
    public function __construct(
        private readonly FooService $fooService,
        private readonly BarService $barService,
    ) {
        echo 'OtherService instantiated.' . PHP_EOL;
    }

    public function execute(): void
    {
        echo 'Executing OtherService...' . PHP_EOL;
        $this->fooService->execute();
        $this->barService->execute();
    }
}
