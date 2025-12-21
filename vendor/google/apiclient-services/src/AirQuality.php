<?php


namespace Google\Service;

use Google\Client;


class AirQuality extends \Google\Service
{
  
  const CLOUD_PLATFORM =
      "https://www.googleapis.com/auth/cloud-platform";

  public $currentConditions;
  public $forecast;
  public $history;
  public $mapTypes_heatmapTiles;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://airquality.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://airquality.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'airquality';

    $this->currentConditions = new AirQuality\Resource\CurrentConditions(
        $this,
        $this->serviceName,
        'currentConditions',
        [
          'methods' => [
            'lookup' => [
              'path' => 'v1/currentConditions:lookup',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
    $this->forecast = new AirQuality\Resource\Forecast(
        $this,
        $this->serviceName,
        'forecast',
        [
          'methods' => [
            'lookup' => [
              'path' => 'v1/forecast:lookup',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
    $this->history = new AirQuality\Resource\History(
        $this,
        $this->serviceName,
        'history',
        [
          'methods' => [
            'lookup' => [
              'path' => 'v1/history:lookup',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
    $this->mapTypes_heatmapTiles = new AirQuality\Resource\MapTypesHeatmapTiles(
        $this,
        $this->serviceName,
        'heatmapTiles',
        [
          'methods' => [
            'lookupHeatmapTile' => [
              'path' => 'v1/mapTypes/{mapType}/heatmapTiles/{zoom}/{x}/{y}',
              'httpMethod' => 'GET',
              'parameters' => [
                'mapType' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'zoom' => [
                  'location' => 'path',
                  'type' => 'integer',
                  'required' => true,
                ],
                'x' => [
                  'location' => 'path',
                  'type' => 'integer',
                  'required' => true,
                ],
                'y' => [
                  'location' => 'path',
                  'type' => 'integer',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
  }
}


class_alias(AirQuality::class, 'Google_Service_AirQuality');
