<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListDeveloperAppsResponse extends \Google\Collection
{
  protected $collection_key = 'app';
  protected $appType = GoogleCloudApigeeV1DeveloperApp::class;
  protected $appDataType = 'array';

  
  public function setApp($app)
  {
    $this->app = $app;
  }
  
  public function getApp()
  {
    return $this->app;
  }
}


class_alias(GoogleCloudApigeeV1ListDeveloperAppsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListDeveloperAppsResponse');
