<?php


namespace Google\Service;

use Google\Client;


class FirebaseDynamicLinks extends \Google\Service
{
  
  const FIREBASE =
      "https://www.googleapis.com/auth/firebase";

  public $managedShortLinks;
  public $shortLinks;
  public $v1;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://firebasedynamiclinks.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://firebasedynamiclinks.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'firebasedynamiclinks';

    $this->managedShortLinks = new FirebaseDynamicLinks\Resource\ManagedShortLinks(
        $this,
        $this->serviceName,
        'managedShortLinks',
        [
          'methods' => [
            'create' => [
              'path' => 'v1/managedShortLinks:create',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
    $this->shortLinks = new FirebaseDynamicLinks\Resource\ShortLinks(
        $this,
        $this->serviceName,
        'shortLinks',
        [
          'methods' => [
            'create' => [
              'path' => 'v1/shortLinks',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
    $this->v1 = new FirebaseDynamicLinks\Resource\V1(
        $this,
        $this->serviceName,
        'v1',
        [
          'methods' => [
            'getLinkStats' => [
              'path' => 'v1/{dynamicLink}/linkStats',
              'httpMethod' => 'GET',
              'parameters' => [
                'dynamicLink' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'durationDays' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'sdkVersion' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],'installAttribution' => [
              'path' => 'v1/installAttribution',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'reopenAttribution' => [
              'path' => 'v1/reopenAttribution',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(FirebaseDynamicLinks::class, 'Google_Service_FirebaseDynamicLinks');
