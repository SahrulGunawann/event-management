<?php


namespace Google\Service;

use Google\Client;


class PolicyTroubleshooter extends \Google\Service
{
  
  const CLOUD_PLATFORM =
      "https://www.googleapis.com/auth/cloud-platform";

  public $iam;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://policytroubleshooter.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://policytroubleshooter.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'policytroubleshooter';

    $this->iam = new PolicyTroubleshooter\Resource\Iam(
        $this,
        $this->serviceName,
        'iam',
        [
          'methods' => [
            'troubleshoot' => [
              'path' => 'v1/iam:troubleshoot',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(PolicyTroubleshooter::class, 'Google_Service_PolicyTroubleshooter');
