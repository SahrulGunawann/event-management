<?php


namespace Google\Service;

use Google\Client;


class AreaInsights extends \Google\Service
{
  
  const CLOUD_PLATFORM =
      "https://www.googleapis.com/auth/cloud-platform";

  public $v1;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://areainsights.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://areainsights.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'areainsights';

    $this->v1 = new AreaInsights\Resource\V1(
        $this,
        $this->serviceName,
        'v1',
        [
          'methods' => [
            'computeInsights' => [
              'path' => 'v1:computeInsights',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(AreaInsights::class, 'Google_Service_AreaInsights');
