<?php


namespace Google\Service;

use Google\Client;


class Safebrowsing extends \Google\Service
{


  public $hashList;
  public $hashLists;
  public $hashes;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://safebrowsing.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://safebrowsing.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v5';
    $this->serviceName = 'safebrowsing';

    $this->hashList = new Safebrowsing\Resource\HashList(
        $this,
        $this->serviceName,
        'hashList',
        [
          'methods' => [
            'get' => [
              'path' => 'v5/hashList/{name}',
              'httpMethod' => 'GET',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'sizeConstraints.maxDatabaseEntries' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'sizeConstraints.maxUpdateEntries' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'version' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],
          ]
        ]
    );
    $this->hashLists = new Safebrowsing\Resource\HashLists(
        $this,
        $this->serviceName,
        'hashLists',
        [
          'methods' => [
            'batchGet' => [
              'path' => 'v5/hashLists:batchGet',
              'httpMethod' => 'GET',
              'parameters' => [
                'names' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'sizeConstraints.maxDatabaseEntries' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'sizeConstraints.maxUpdateEntries' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'version' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
              ],
            ],'list' => [
              'path' => 'v5/hashLists',
              'httpMethod' => 'GET',
              'parameters' => [
                'pageSize' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'pageToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],
          ]
        ]
    );
    $this->hashes = new Safebrowsing\Resource\Hashes(
        $this,
        $this->serviceName,
        'hashes',
        [
          'methods' => [
            'search' => [
              'path' => 'v5/hashes:search',
              'httpMethod' => 'GET',
              'parameters' => [
                'hashPrefixes' => [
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


class_alias(Safebrowsing::class, 'Google_Service_Safebrowsing');
