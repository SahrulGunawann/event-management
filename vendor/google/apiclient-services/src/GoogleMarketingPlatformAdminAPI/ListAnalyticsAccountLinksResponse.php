<?php


namespace Google\Service\GoogleMarketingPlatformAdminAPI;

class ListAnalyticsAccountLinksResponse extends \Google\Collection
{
  protected $collection_key = 'analyticsAccountLinks';
  protected $analyticsAccountLinksType = AnalyticsAccountLink::class;
  protected $analyticsAccountLinksDataType = 'array';
  
  public $nextPageToken;

  
  public function setAnalyticsAccountLinks($analyticsAccountLinks)
  {
    $this->analyticsAccountLinks = $analyticsAccountLinks;
  }
  
  public function getAnalyticsAccountLinks()
  {
    return $this->analyticsAccountLinks;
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


class_alias(ListAnalyticsAccountLinksResponse::class, 'Google_Service_GoogleMarketingPlatformAdminAPI_ListAnalyticsAccountLinksResponse');
