<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Container;
use App\Services\FooService;
use App\Services\OtherService;

$container = new Container();

$fooService = $container->get(FooService::class);
$otherService = $container->get(OtherService::class);

$fooService->execute();
$otherService->execute();
