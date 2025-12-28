<?php


namespace Google\Service;

use Google\Client;


class ACMEDNS extends \Google\Service
{


  public $acmeChallengeSets;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://acmedns.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://acmedns.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'acmedns';

    $this->acmeChallengeSets = new ACMEDNS\Resource\AcmeChallengeSets(
        $this,
        $this->serviceName,
        'acmeChallengeSets',
        [
          'methods' => [
            'get' => [
              'path' => 'v1/acmeChallengeSets/{rootDomain}',
              'httpMethod' => 'GET',
              'parameters' => [
                'rootDomain' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'rotateChallenges' => [
              'path' => 'v1/acmeChallengeSets/{rootDomain}:rotateChallenges',
              'httpMethod' => 'POST',
              'parameters' => [
                'rootDomain' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
  }
}


class_alias(ACMEDNS::class, 'Google_Service_ACMEDNS');
