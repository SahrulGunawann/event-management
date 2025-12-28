<?php


namespace Google\Service\Dfareporting;

class AdsListResponse extends \Google\Collection
{
  protected $collection_key = 'ads';
  protected $adsType = Ad::class;
  protected $adsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setAds($ads)
  {
    $this->ads = $ads;
  }
  
  public function getAds()
  {
    return $this->ads;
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


class_alias(AdsListResponse::class, 'Google_Service_Dfareporting_AdsListResponse');
