<?php


namespace Google\Service\Dfareporting;

class AdvertisersListResponse extends \Google\Collection
{
  protected $collection_key = 'advertisers';
  protected $advertisersType = Advertiser::class;
  protected $advertisersDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setAdvertisers($advertisers)
  {
    $this->advertisers = $advertisers;
  }
  
  public function getAdvertisers()
  {
    return $this->advertisers;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(AdvertisersListResponse::class, 'Google_Service_Dfareporting_AdvertisersListResponse');
