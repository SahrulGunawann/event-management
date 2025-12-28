<?php


namespace Google\Service;

use Google\Client;


class DataManager extends \Google\Service
{
  
  const DATAMANAGER =
      "https://www.googleapis.com/auth/datamanager";

  public $audienceMembers;
  public $events;
  public $requestStatus;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://datamanager.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://datamanager.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'datamanager';

    $this->audienceMembers = new DataManager\Resource\AudienceMembers(
        $this,
        $this->serviceName,
        'audienceMembers',
        [
          'methods' => [
            'ingest' => [
              'path' => 'v1/audienceMembers:ingest',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'remove' => [
              'path' => 'v1/audienceMembers:remove',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
    $this->events = new DataManager\Resource\Events(
        $this,
        $this->serviceName,
        'events',
        [
          'methods' => [
            'ingest' => [
              'path' => 'v1/events:ingest',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
    $this->requestStatus = new DataManager\Resource\RequestStatus(
        $this,
        $this->serviceName,
        'requestStatus',
        [
          'methods' => [
            'retrieve' => [
              'path' => 'v1/requestStatus:retrieve',
              'httpMethod' => 'GET',
              'parameters' => [
                'requestId' => [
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


class_alias(DataManager::class, 'Google_Service_DataManager');
