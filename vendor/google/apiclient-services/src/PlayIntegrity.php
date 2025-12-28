<?php


namespace Google\Service;

use Google\Client;


class PlayIntegrity extends \Google\Service
{
  
  const PLAYINTEGRITY =
      "https://www.googleapis.com/auth/playintegrity";

  public $deviceRecall;
  public $v1;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://playintegrity.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://playintegrity.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'playintegrity';

    $this->deviceRecall = new PlayIntegrity\Resource\DeviceRecall(
        $this,
        $this->serviceName,
        'deviceRecall',
        [
          'methods' => [
            'write' => [
              'path' => 'v1/{+packageName}/deviceRecall:write',
              'httpMethod' => 'POST',
              'parameters' => [
                'packageName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->v1 = new PlayIntegrity\Resource\V1(
        $this,
        $this->serviceName,
        'v1',
        [
          'methods' => [
            'decodeIntegrityToken' => [
              'path' => 'v1/{+packageName}:decodeIntegrityToken',
              'httpMethod' => 'POST',
              'parameters' => [
                'packageName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'decodePcIntegrityToken' => [
              'path' => 'v1/{+packageName}:decodePcIntegrityToken',
              'httpMethod' => 'POST',
              'parameters' => [
                'packageName' => [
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


class_alias(PlayIntegrity::class, 'Google_Service_PlayIntegrity');
