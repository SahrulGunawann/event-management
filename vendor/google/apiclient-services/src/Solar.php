<?php


namespace Google\Service;

use Google\Client;


class Solar extends \Google\Service
{
  
  const CLOUD_PLATFORM =
      "https://www.googleapis.com/auth/cloud-platform";

  public $buildingInsights;
  public $dataLayers;
  public $geoTiff;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://solar.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://solar.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'solar';

    $this->buildingInsights = new Solar\Resource\BuildingInsights(
        $this,
        $this->serviceName,
        'buildingInsights',
        [
          'methods' => [
            'findClosest' => [
              'path' => 'v1/buildingInsights:findClosest',
              'httpMethod' => 'GET',
              'parameters' => [
                'exactQualityRequired' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'experiments' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'location.latitude' => [
                  'location' => 'query',
                  'type' => 'number',
                ],
                'location.longitude' => [
                  'location' => 'query',
                  'type' => 'number',
                ],
                'requiredQuality' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],
          ]
        ]
    );
    $this->dataLayers = new Solar\Resource\DataLayers(
        $this,
        $this->serviceName,
        'dataLayers',
        [
          'methods' => [
            'get' => [
              'path' => 'v1/dataLayers:get',
              'httpMethod' => 'GET',
              'parameters' => [
                'exactQualityRequired' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'experiments' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'location.latitude' => [
                  'location' => 'query',
                  'type' => 'number',
                ],
                'location.longitude' => [
                  'location' => 'query',
                  'type' => 'number',
                ],
                'pixelSizeMeters' => [
                  'location' => 'query',
                  'type' => 'number',
                ],
                'radiusMeters' => [
                  'location' => 'query',
                  'type' => 'number',
                ],
                'requiredQuality' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'view' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],
          ]
        ]
    );
    $this->geoTiff = new Solar\Resource\GeoTiff(
        $this,
        $this->serviceName,
        'geoTiff',
        [
          'methods' => [
            'get' => [
              'path' => 'v1/geoTiff:get',
              'httpMethod' => 'GET',
              'parameters' => [
                'id' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],
          ]
        ]
    );
  }
}


class_alias(Solar::class, 'Google_Service_Solar');
