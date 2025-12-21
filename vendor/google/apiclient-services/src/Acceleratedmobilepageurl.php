<?php


namespace Google\Service;

use Google\Client;


class Acceleratedmobilepageurl extends \Google\Service
{


  public $ampUrls;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://acceleratedmobilepageurl.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://acceleratedmobilepageurl.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'acceleratedmobilepageurl';

    $this->ampUrls = new Acceleratedmobilepageurl\Resource\AmpUrls(
        $this,
        $this->serviceName,
        'ampUrls',
        [
          'methods' => [
            'batchGet' => [
              'path' => 'v1/ampUrls:batchGet',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(Acceleratedmobilepageurl::class, 'Google_Service_Acceleratedmobilepageurl');
