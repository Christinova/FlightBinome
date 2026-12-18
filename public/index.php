<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

Flight::set('flight.views.path', dirname(__DIR__) . '/app/views');

Flight::route('/', function (): void {
    Flight::render('home', ['projectName' => 'FlightBinome']);
});

Flight::start();