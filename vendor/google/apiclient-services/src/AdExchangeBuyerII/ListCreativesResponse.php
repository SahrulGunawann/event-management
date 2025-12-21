<?php


namespace Google\Service\AdExchangeBuyerII;

class ListCreativesResponse extends \Google\Collection
{
  protected $collection_key = 'creatives';
  protected $creativesType = Creative::class;
  protected $creativesDataType = 'array';
  
  public $nextPageToken;

  
  public function setCreatives($creatives)
  {
    $this->creatives = $creatives;
  }
  
  public function getCreatives()
  {
    return $this->creatives;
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


class_alias(ListCreativesResponse::class, 'Google_Service_AdExchangeBuyerII_ListCreativesResponse');
