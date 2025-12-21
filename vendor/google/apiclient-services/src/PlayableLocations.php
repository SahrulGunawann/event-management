<?php


namespace Google\Service;

use Google\Client;


class PlayableLocations extends \Google\Service
{


  public $v3;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://playablelocations.googleapis.com/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v3';
    $this->serviceName = 'playablelocations';

    $this->v3 = new PlayableLocations\Resource\V3(
        $this,
        $this->serviceName,
        'v3',
        [
          'methods' => [
            'logImpressions' => [
              'path' => 'v3:logImpressions',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'logPlayerReports' => [
              'path' => 'v3:logPlayerReports',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'samplePlayableLocations' => [
              'path' => 'v3:samplePlayableLocations',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(PlayableLocations::class, 'Google_Service_PlayableLocations');
