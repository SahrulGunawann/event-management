<?php


namespace Google\Service\FirebaseManagement;

class ListAndroidAppsResponse extends \Google\Collection
{
  protected $collection_key = 'apps';
  protected $appsType = AndroidApp::class;
  protected $appsDataType = 'array';
  
  public $nextPageToken;

  
  public function setApps($apps)
  {
    $this->apps = $apps;
  }
  
  public function getApps()
  {
    return $this->apps;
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


class_alias(ListAndroidAppsResponse::class, 'Google_Service_FirebaseManagement_ListAndroidAppsResponse');
