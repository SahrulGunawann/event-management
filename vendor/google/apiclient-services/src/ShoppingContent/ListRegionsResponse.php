<?php


namespace Google\Service\ShoppingContent;

class ListRegionsResponse extends \Google\Collection
{
  protected $collection_key = 'regions';
  
  public $nextPageToken;
  protected $regionsType = Region::class;
  protected $regionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRegions($regions)
  {
    $this->regions = $regions;
  }
  
  public function getRegions()
  {
    return $this->regions;
  }
}


class_alias(ListRegionsResponse::class, 'Google_Service_ShoppingContent_ListRegionsResponse');
