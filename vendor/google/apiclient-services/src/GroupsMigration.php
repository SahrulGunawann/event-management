<?php


namespace Google\Service;

use Google\Client;


class GroupsMigration extends \Google\Service
{
  
  const APPS_GROUPS_MIGRATION =
      "https://www.googleapis.com/auth/apps.groups.migration";

  public $archive;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://groupsmigration.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://groupsmigration.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'groupsmigration';

    $this->archive = new GroupsMigration\Resource\Archive(
        $this,
        $this->serviceName,
        'archive',
        [
          'methods' => [
            'insert' => [
              'path' => 'groups/v1/groups/{groupId}/archive',
              'httpMethod' => 'POST',
              'parameters' => [
                'groupId' => [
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


class_alias(GroupsMigration::class, 'Google_Service_GroupsMigration');
