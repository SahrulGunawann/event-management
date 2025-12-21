<?php


namespace Google\Service\AdMob;

class ListAppsResponse extends \Google\Collection
{
  protected $collection_key = 'apps';
  protected $appsType = App::class;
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


class_alias(ListAppsResponse::class, 'Google_Service_AdMob_ListAppsResponse');
