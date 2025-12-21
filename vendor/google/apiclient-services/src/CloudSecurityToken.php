<?php


namespace Google\Service;

use Google\Client;


class CloudSecurityToken extends \Google\Service
{


  public $v1;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://sts.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://sts.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'sts';

    $this->v1 = new CloudSecurityToken\Resource\V1(
        $this,
        $this->serviceName,
        'v1',
        [
          'methods' => [
            'token' => [
              'path' => 'v1/token',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(CloudSecurityToken::class, 'Google_Service_CloudSecurityToken');
