<?php


namespace Google\Service;

use Google\Client;


class Fcmdata extends \Google\Service
{
  
  const CLOUD_PLATFORM =
      "https://www.googleapis.com/auth/cloud-platform";

  public $projects_androidApps_deliveryData;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://fcmdata.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://fcmdata.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1beta1';
    $this->serviceName = 'fcmdata';

    $this->projects_androidApps_deliveryData = new Fcmdata\Resource\ProjectsAndroidAppsDeliveryData(
        $this,
        $this->serviceName,
        'deliveryData',
        [
          'methods' => [
            'list' => [
              'path' => 'v1beta1/{+parent}/deliveryData',
              'httpMethod' => 'GET',
              'parameters' => [
                'parent' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'pageSize' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'pageToken' => [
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


class_alias(Fcmdata::class, 'Google_Service_Fcmdata');
