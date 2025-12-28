<?php


namespace Google\Service;

use Google\Client;


class Pollen extends \Google\Service
{
  
  const CLOUD_PLATFORM =
      "https://www.googleapis.com/auth/cloud-platform";

  public $forecast;
  public $mapTypes_heatmapTiles;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://pollen.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://pollen.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'pollen';

    $this->forecast = new Pollen\Resource\Forecast(
        $this,
        $this->serviceName,
        'forecast',
        [
          'methods' => [
            'lookup' => [
              'path' => 'v1/forecast:lookup',
              'httpMethod' => 'GET',
              'parameters' => [
                'days' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'languageCode' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'location.latitude' => [
                  'location' => 'query',
                  'type' => 'number',
                ],
                'location.longitude' => [
                  'location' => 'query',
                  'type' => 'number',
                ],
                'pageSize' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'pageToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'plantsDescription' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
              ],
            ],
          ]
        ]
    );
    $this->mapTypes_heatmapTiles = new Pollen\Resource\MapTypesHeatmapTiles(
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


class_alias(Pollen::class, 'Google_Service_Pollen');
