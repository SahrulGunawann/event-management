<?php


namespace Google\Service\ChecksService;

class GoogleChecksAccountV1alphaListAppsResponse extends \Google\Collection
{
  protected $collection_key = 'apps';
  protected $appsType = GoogleChecksAccountV1alphaApp::class;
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


class_alias(GoogleChecksAccountV1alphaListAppsResponse::class, 'Google_Service_ChecksService_GoogleChecksAccountV1alphaListAppsResponse');
