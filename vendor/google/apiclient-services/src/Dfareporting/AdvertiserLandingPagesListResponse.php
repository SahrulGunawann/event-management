<?php


namespace Google\Service\Dfareporting;

class AdvertiserLandingPagesListResponse extends \Google\Collection
{
  protected $collection_key = 'landingPages';
  
  public $kind;
  protected $landingPagesType = LandingPage::class;
  protected $landingPagesDataType = 'array';
  
  public $nextPageToken;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLandingPages($landingPages)
  {
    $this->landingPages = $landingPages;
  }
  
  public function getLandingPages()
  {
    return $this->landingPages;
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


class_alias(AdvertiserLandingPagesListResponse::class, 'Google_Service_Dfareporting_AdvertiserLandingPagesListResponse');
