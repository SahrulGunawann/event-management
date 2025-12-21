<?php


namespace Google\Service;

use Google\Client;


class Webfonts extends \Google\Service
{


  public $webfonts;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://webfonts.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://webfonts.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'webfonts';

    $this->webfonts = new Webfonts\Resource\Webfonts(
        $this,
        $this->serviceName,
        'webfonts',
        [
          'methods' => [
            'list' => [
              'path' => 'v1/webfonts',
              'httpMethod' => 'GET',
              'parameters' => [
                'capability' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'category' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'family' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'sort' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'subset' => [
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


class_alias(Webfonts::class, 'Google_Service_Webfonts');
