<?php


namespace Google\Service;

use Google\Client;


class CivicInfo extends \Google\Service
{


  public $divisions;
  public $elections;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://civicinfo.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://civicinfo.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v2';
    $this->serviceName = 'civicinfo';

    $this->divisions = new CivicInfo\Resource\Divisions(
        $this,
        $this->serviceName,
        'divisions',
        [
          'methods' => [
            'queryDivisionByAddress' => [
              'path' => 'civicinfo/v2/divisionsByAddress',
              'httpMethod' => 'GET',
              'parameters' => [
                'address' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],'search' => [
              'path' => 'civicinfo/v2/divisions',
              'httpMethod' => 'GET',
              'parameters' => [
                'query' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],
          ]
        ]
    );
    $this->elections = new CivicInfo\Resource\Elections(
        $this,
        $this->serviceName,
        'elections',
        [
          'methods' => [
            'electionQuery' => [
              'path' => 'civicinfo/v2/elections',
              'httpMethod' => 'GET',
              'parameters' => [
                'productionDataOnly' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
              ],
            ],'voterInfoQuery' => [
              'path' => 'civicinfo/v2/voterinfo',
              'httpMethod' => 'GET',
              'parameters' => [
                'address' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'electionId' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'officialOnly' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'productionDataOnly' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'returnAllAvailableData' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
              ],
            ],
          ]
        ]
    );
  }
}


class_alias(CivicInfo::class, 'Google_Service_CivicInfo');
