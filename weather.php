<?php
require_once __DIR__ . '/vendor/autoload.php';

use Serge\WeatherApp\WeatherService;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$apiKey = $_ENV['WEATHER_API_KEY'];
$apiUrl = $_ENV['WEATHER_API_URL'];

if($argc < 2){
    echo "Correct Usage: php weather.php city";
    exit(1);
}

$weatherService = new WeatherService($apiKey, $apiUrl);

$city = $argv[1];

echo "Getting weather for $city...\n";

$weather = $weatherService->getWeather($city);

echo "\n";
echo "City: ".$weather['city']."\n";
echo "Temperature: " . $weather['temperature'] . "°C\n";
echo "Description: " . $weather["description"] . "\n";
echo "Humidity: " . $weather ["humidity"] . "%\n";


//var_dump($wheater);
