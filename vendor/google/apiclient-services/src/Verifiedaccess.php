<?php


namespace Google\Service;

use Google\Client;


class Verifiedaccess extends \Google\Service
{
  
  const VERIFIEDACCESS =
      "https://www.googleapis.com/auth/verifiedaccess";

  public $challenge;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://verifiedaccess.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://verifiedaccess.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v2';
    $this->serviceName = 'verifiedaccess';

    $this->challenge = new Verifiedaccess\Resource\Challenge(
        $this,
        $this->serviceName,
        'challenge',
        [
          'methods' => [
            'generate' => [
              'path' => 'v2/challenge:generate',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'verify' => [
              'path' => 'v2/challenge:verify',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(Verifiedaccess::class, 'Google_Service_Verifiedaccess');
