<?php


namespace Google\Service;

use Google\Client;


class Chromewebstore extends \Google\Service
{
  
  const CHROMEWEBSTORE =
      "https://www.googleapis.com/auth/chromewebstore";
  
  const CHROMEWEBSTORE_READONLY =
      "https://www.googleapis.com/auth/chromewebstore.readonly";

  public $media;
  public $publishers_items;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://chromewebstore.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://chromewebstore.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v2';
    $this->serviceName = 'chromewebstore';

    $this->media = new Chromewebstore\Resource\Media(
        $this,
        $this->serviceName,
        'media',
        [
          'methods' => [
            'upload' => [
              'path' => 'v2/{+name}:upload',
              'httpMethod' => 'POST',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->publishers_items = new Chromewebstore\Resource\PublishersItems(
        $this,
        $this->serviceName,
        'items',
        [
          'methods' => [
            'cancelSubmission' => [
              'path' => 'v2/{+name}:cancelSubmission',
              'httpMethod' => 'POST',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'fetchStatus' => [
              'path' => 'v2/{+name}:fetchStatus',
              'httpMethod' => 'GET',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'publish' => [
              'path' => 'v2/{+name}:publish',
              'httpMethod' => 'POST',
              'parameters' => [
                'name' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'setPublishedDeployPercentage' => [
              'path' => 'v2/{+name}:setPublishedDeployPercentage',
              'httpMethod' => 'POST',
              'parameters' => [
                'name' => [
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


class_alias(Chromewebstore::class, 'Google_Service_Chromewebstore');
