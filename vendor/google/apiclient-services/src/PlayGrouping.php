<?php


namespace Google\Service;

use Google\Client;


class PlayGrouping extends \Google\Service
{


  public $apps_tokens;
  public $apps_tokens_tags;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://playgrouping.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://playgrouping.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1alpha1';
    $this->serviceName = 'playgrouping';

    $this->apps_tokens = new PlayGrouping\Resource\AppsTokens(
        $this,
        $this->serviceName,
        'tokens',
        [
          'methods' => [
            'verify' => [
              'path' => 'v1alpha1/{+appPackage}/{+token}:verify',
              'httpMethod' => 'POST',
              'parameters' => [
                'appPackage' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'token' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->apps_tokens_tags = new PlayGrouping\Resource\AppsTokensTags(
        $this,
        $this->serviceName,
        'tags',
        [
          'methods' => [
            'createOrUpdate' => [
              'path' => 'v1alpha1/{+appPackage}/{+token}/tags:createOrUpdate',
              'httpMethod' => 'POST',
              'parameters' => [
                'appPackage' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'token' => [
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


class_alias(PlayGrouping::class, 'Google_Service_PlayGrouping');
