<?php


namespace Google\Service;

use Google\Client;


class DriveActivity extends \Google\Service
{
  
  const DRIVE_ACTIVITY =
      "https://www.googleapis.com/auth/drive.activity";
  
  const DRIVE_ACTIVITY_READONLY =
      "https://www.googleapis.com/auth/drive.activity.readonly";

  public $activity;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://driveactivity.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://driveactivity.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v2';
    $this->serviceName = 'driveactivity';

    $this->activity = new DriveActivity\Resource\Activity(
        $this,
        $this->serviceName,
        'activity',
        [
          'methods' => [
            'query' => [
              'path' => 'v2/activity:query',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],
          ]
        ]
    );
  }
}


class_alias(DriveActivity::class, 'Google_Service_DriveActivity');
