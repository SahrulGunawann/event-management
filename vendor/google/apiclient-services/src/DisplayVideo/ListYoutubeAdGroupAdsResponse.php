<?php


namespace Google\Service\DisplayVideo;

class ListYoutubeAdGroupAdsResponse extends \Google\Collection
{
  protected $collection_key = 'youtubeAdGroupAds';
  
  public $nextPageToken;
  protected $youtubeAdGroupAdsType = YoutubeAdGroupAd::class;
  protected $youtubeAdGroupAdsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setYoutubeAdGroupAds($youtubeAdGroupAds)
  {
    $this->youtubeAdGroupAds = $youtubeAdGroupAds;
  }
  
  public function getYoutubeAdGroupAds()
  {
    return $this->youtubeAdGroupAds;
  }
}


class_alias(ListYoutubeAdGroupAdsResponse::class, 'Google_Service_DisplayVideo_ListYoutubeAdGroupAdsResponse');
