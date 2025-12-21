<?php


namespace Google\Service;

use Google\Client;


class Groupssettings extends \Google\Service
{
  
  const APPS_GROUPS_SETTINGS =
      "https://www.googleapis.com/auth/apps.groups.settings";

  public $groups;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://www.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://www.UNIVERSE_DOMAIN/';
    $this->servicePath = 'groups/v1/groups/';
    $this->batchPath = 'batch/groupssettings/v1';
    $this->version = 'v1';
    $this->serviceName = 'groupssettings';

    $this->groups = new Groupssettings\Resource\Groups(
        $this,
        $this->serviceName,
        'groups',
        [
          'methods' => [
            'get' => [
              'path' => '{groupUniqueId}',
              'httpMethod' => 'GET',
              'parameters' => [
                'groupUniqueId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'patch' => [
              'path' => '{groupUniqueId}',
              'httpMethod' => 'PATCH',
              'parameters' => [
                'groupUniqueId' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'update' => [
              'path' => '{groupUniqueId}',
              'httpMethod' => 'PUT',
              'parameters' => [
                'groupUniqueId' => [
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


class_alias(Groupssettings::class, 'Google_Service_Groupssettings');
