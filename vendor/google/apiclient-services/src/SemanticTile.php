<?php


namespace Google\Service;

use Google\Client;


class SemanticTile extends \Google\Service
{


  public $featuretiles;
  public $terraintiles;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://vectortile.googleapis.com/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'vectortile';

    $this->featuretiles = new SemanticTile\Resource\Featuretiles(
        $this,
        $this->serviceName,
        'featuretiles',
        [
          'methods' => [
            'get' => [
              'path' => 'v1/{+name}',
              'httpMethod' => 'GET',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'alwaysIncludeBuildingFootprints' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'clientInfo.apiClient' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'clientInfo.applicationId' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'clientInfo.applicationVersion' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'clientInfo.deviceModel' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'clientInfo.operatingSystem' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'clientInfo.platform' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'clientInfo.userId' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'clientTileVersionId' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'enableDetailedHighwayTypes' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'enableFeatureNames' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'enableModeledVolumes' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'enablePoliticalFeatures' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'enablePrivateRoads' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'enableUnclippedBuildings' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'languageCode' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'regionCode' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],
          ]
        ]
    );
    $this->terraintiles = new SemanticTile\Resource\Terraintiles(
        $this,
        $this->serviceName,
        'terraintiles',
        [
          'methods' => [
            'get' => [
              'path' => 'v1/{+name}',
              'httpMethod' => 'GET',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'altitudePrecisionCentimeters' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'clientInfo.apiClient' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'clientInfo.applicationId' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'clientInfo.applicationVersion' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'clientInfo.deviceModel' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'clientInfo.operatingSystem' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'clientInfo.platform' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'clientInfo.userId' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'maxElevationResolutionCells' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'minElevationResolutionCells' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'terrainFormats' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
              ],
            ],
          ]
        ]
    );
  }
}


class_alias(SemanticTile::class, 'Google_Service_SemanticTile');
