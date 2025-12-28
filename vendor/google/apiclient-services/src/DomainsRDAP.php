<?php


namespace Google\Service;

use Google\Client;


class DomainsRDAP extends \Google\Service
{


  public $autnum;
  public $domain;
  public $entity;
  public $ip;
  public $nameserver;
  public $v1;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://domainsrdap.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://domainsrdap.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'domainsrdap';

    $this->autnum = new DomainsRDAP\Resource\Autnum(
        $this,
        $this->serviceName,
        'autnum',
        [
          'methods' => [
            'get' => [
              'path' => 'v1/autnum/{autnumId}',
              'httpMethod' => 'GET',
              'parameters' => [
                'autnumId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->domain = new DomainsRDAP\Resource\Domain(
        $this,
        $this->serviceName,
        'domain',
        [
          'methods' => [
            'get' => [
              'path' => 'v1/domain/{+domainName}',
              'httpMethod' => 'GET',
              'parameters' => [
                'domainName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->entity = new DomainsRDAP\Resource\Entity(
        $this,
        $this->serviceName,
        'entity',
        [
          'methods' => [
            'get' => [
              'path' => 'v1/entity/{entityId}',
              'httpMethod' => 'GET',
              'parameters' => [
                'entityId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->ip = new DomainsRDAP\Resource\Ip(
        $this,
        $this->serviceName,
        'ip',
        [
          'methods' => [
            'get' => [
              'path' => 'v1/ip/{ipId}/{ipId1}',
              'httpMethod' => 'GET',
              'parameters' => [
                'ipId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'ipId1' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->nameserver = new DomainsRDAP\Resource\Nameserver(
        $this,
        $this->serviceName,
        'nameserver',
        [
          'methods' => [
            'get' => [
              'path' => 'v1/nameserver/{nameserverId}',
              'httpMethod' => 'GET',
              'parameters' => [
                'nameserverId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->v1 = new DomainsRDAP\Resource\V1(
        $this,
        $this->serviceName,
        'v1',
        [
          'methods' => [
            'getDomains' => [
              'path' => 'v1/domains',
              'httpMethod' => 'GET',
              'parameters' => [],
            ],'getEntities' => [
              'path' => 'v1/entities',
              'httpMethod' => 'GET',
              'parameters' => [],
            ],'getHelp' => [
              'path' => 'v1/help',
              'httpMethod' => 'GET',
              'parameters' => [],
            ],'getIp' => [
              'path' => 'v1/ip',
              'httpMethod' => 'GET',
              'parameters' => [],
            ],'getNameservers' => [
              'path' => 'v1/nameservers',
              'httpMethod' => 'GET',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(DomainsRDAP::class, 'Google_Service_DomainsRDAP');
