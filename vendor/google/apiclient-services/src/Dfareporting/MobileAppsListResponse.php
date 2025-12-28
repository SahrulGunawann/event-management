<?php


namespace Google\Service\Dfareporting;

class MobileAppsListResponse extends \Google\Collection
{
  protected $collection_key = 'mobileApps';
  
  public $kind;
  protected $mobileAppsType = MobileApp::class;
  protected $mobileAppsDataType = 'array';
  
  public $nextPageToken;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMobileApps($mobileApps)
  {
    $this->mobileApps = $mobileApps;
  }
  
  public function getMobileApps()
  {
    return $this->mobileApps;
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


class_alias(MobileAppsListResponse::class, 'Google_Service_Dfareporting_MobileAppsListResponse');
