<?php
require_once __DIR__ . '/vendor/autoload.php';

use Serge\WeatherApp\WeatherService;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$apiKey = $_ENV['WEATHER_API_KEY'];
$apiUrl = $_ENV['WEATHER_API_URL'];

$weatherService = new WeatherService($apiKey, $apiUrl);

$city = 'Vienna';

$wheater = $weatherService->getWeather($city);

var_dump($wheater);
