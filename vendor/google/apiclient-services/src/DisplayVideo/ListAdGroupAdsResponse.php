<?php


namespace Google\Service\DisplayVideo;

class ListAdGroupAdsResponse extends \Google\Collection
{
  protected $collection_key = 'adGroupAds';
  protected $adGroupAdsType = AdGroupAd::class;
  protected $adGroupAdsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAdGroupAds($adGroupAds)
  {
    $this->adGroupAds = $adGroupAds;
  }
  
  public function getAdGroupAds()
  {
    return $this->adGroupAds;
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


class_alias(ListAdGroupAdsResponse::class, 'Google_Service_DisplayVideo_ListAdGroupAdsResponse');
