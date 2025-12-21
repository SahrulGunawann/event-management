<?php


namespace Google\Service;

use Google\Client;


class TrafficDirectorService extends \Google\Service
{
  
  const CLOUD_PLATFORM =
      "https://www.googleapis.com/auth/cloud-platform";

  public $discovery;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://trafficdirector.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://trafficdirector.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v3';
    $this->serviceName = 'trafficdirector';

    $this->discovery = new TrafficDirectorService\Resource\Discovery(
        $this,
        $this->serviceName,
        'discovery',
        [
          'methods' => [
            'client_status' => [
              'path' => 'v3/discovery:client_status',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(TrafficDirectorService::class, 'Google_Service_TrafficDirectorService');
