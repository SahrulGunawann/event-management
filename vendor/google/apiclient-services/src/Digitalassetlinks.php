<?php


namespace Google\Service;

use Google\Client;


class Digitalassetlinks extends \Google\Service
{


  public $assetlinks;
  public $statements;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://digitalassetlinks.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://digitalassetlinks.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'digitalassetlinks';

    $this->assetlinks = new Digitalassetlinks\Resource\Assetlinks(
        $this,
        $this->serviceName,
        'assetlinks',
        [
          'methods' => [
            'bulkCheck' => [
              'path' => 'v1/assetlinks:bulkCheck',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'check' => [
              'path' => 'v1/assetlinks:check',
              'httpMethod' => 'GET',
              'parameters' => [
                'relation' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'returnRelationExtensions' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'source.androidApp.certificate.sha256Fingerprint' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'source.androidApp.packageName' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'source.web.site' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'target.androidApp.certificate.sha256Fingerprint' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'target.androidApp.packageName' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'target.web.site' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],
          ]
        ]
    );
    $this->statements = new Digitalassetlinks\Resource\Statements(
        $this,
        $this->serviceName,
        'statements',
        [
          'methods' => [
            'list' => [
              'path' => 'v1/statements:list',
              'httpMethod' => 'GET',
              'parameters' => [
                'relation' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'returnRelationExtensions' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'source.androidApp.certificate.sha256Fingerprint' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'source.androidApp.packageName' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'source.web.site' => [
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


class_alias(Digitalassetlinks::class, 'Google_Service_Digitalassetlinks');
