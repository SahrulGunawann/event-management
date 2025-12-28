<?php


namespace Google\Service\DisplayVideo;

class ListPartnersResponse extends \Google\Collection
{
  protected $collection_key = 'partners';
  
  public $nextPageToken;
  protected $partnersType = Partner::class;
  protected $partnersDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPartners($partners)
  {
    $this->partners = $partners;
  }
  
  public function getPartners()
  {
    return $this->partners;
  }
}


class_alias(ListPartnersResponse::class, 'Google_Service_DisplayVideo_ListPartnersResponse');
