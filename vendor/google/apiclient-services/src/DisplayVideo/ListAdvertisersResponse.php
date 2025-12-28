<?php


namespace Google\Service\DisplayVideo;

class ListAdvertisersResponse extends \Google\Collection
{
  protected $collection_key = 'advertisers';
  protected $advertisersType = Advertiser::class;
  protected $advertisersDataType = 'array';
  
  public $nextPageToken;

  
  public function setAdvertisers($advertisers)
  {
    $this->advertisers = $advertisers;
  }
  
  public function getAdvertisers()
  {
    return $this->advertisers;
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


class_alias(ListAdvertisersResponse::class, 'Google_Service_DisplayVideo_ListAdvertisersResponse');
