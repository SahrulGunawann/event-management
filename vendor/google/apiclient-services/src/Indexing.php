<?php


namespace Google\Service;

use Google\Client;


class Indexing extends \Google\Service
{
  
  const INDEXING =
      "https://www.googleapis.com/auth/indexing";

  public $urlNotifications;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://indexing.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://indexing.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v3';
    $this->serviceName = 'indexing';

    $this->urlNotifications = new Indexing\Resource\UrlNotifications(
        $this,
        $this->serviceName,
        'urlNotifications',
        [
          'methods' => [
            'getMetadata' => [
              'path' => 'v3/urlNotifications/metadata',
              'httpMethod' => 'GET',
              'parameters' => [
                'url' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],'publish' => [
              'path' => 'v3/urlNotifications:publish',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(Indexing::class, 'Google_Service_Indexing');
