<?php


namespace Google\Service;

use Google\Client;


class Kgsearch extends \Google\Service
{


  public $entities;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://kgsearch.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://kgsearch.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'kgsearch';

    $this->entities = new Kgsearch\Resource\Entities(
        $this,
        $this->serviceName,
        'entities',
        [
          'methods' => [
            'search' => [
              'path' => 'v1/entities:search',
              'httpMethod' => 'GET',
              'parameters' => [
                'ids' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'indent' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'languages' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'limit' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'prefix' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'query' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'types' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
              ],
            ],
          ]
        ]
    );
  }
}


class_alias(Kgsearch::class, 'Google_Service_Kgsearch');
