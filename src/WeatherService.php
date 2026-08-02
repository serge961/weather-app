<?php

namespace Serge\WeatherApp;

use GuzzleHttp\Client;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

class WeatherService 
{
    private Client $client;


    public function __construct(
        private readonly string $apiKey,
        private readonly string $apiUrl
    )
    {
        $this->client = new Client();

    }

    public function getWeather(string $city): array
    {
        $response = $this->client->get($this->apiUrl,[
            'query'=>[
                'q'=>$city,
                'appid'=>$this->apiKey,
                'units'=>'metric',
            ]
        ]);

        $weatherData = json_decode($response->getBody()->getContents(), true);

        return [
            'city'=>$weatherData['name'],
            'temperature'=>$weatherData['main']['temp'],
            'description'=>$weatherData['weather'][0]['description'],
            'humidity'=>$weatherData['main']['humidity'] 
        ];

        // Implementation for fetching weather data
    }






    // Implementation for weather service
}
