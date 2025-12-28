<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListAppsResponse extends \Google\Collection
{
  protected $collection_key = 'app';
  protected $appType = GoogleCloudApigeeV1App::class;
  protected $appDataType = 'array';
  
  public $nextPageToken;
  
  public $totalSize;

  
  public function setApp($app)
  {
    $this->app = $app;
  }
  
  public function getApp()
  {
    return $this->app;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(GoogleCloudApigeeV1ListAppsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListAppsResponse');
