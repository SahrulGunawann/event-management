<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListAppGroupAppsResponse extends \Google\Collection
{
  protected $collection_key = 'appGroupApps';
  protected $appGroupAppsType = GoogleCloudApigeeV1AppGroupApp::class;
  protected $appGroupAppsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAppGroupApps($appGroupApps)
  {
    $this->appGroupApps = $appGroupApps;
  }
  
  public function getAppGroupApps()
  {
    return $this->appGroupApps;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudApigeeV1ListAppGroupAppsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListAppGroupAppsResponse');
