<?php


namespace Google\Service\TagManager;

class ListZonesResponse extends \Google\Collection
{
  protected $collection_key = 'zone';
  
  public $nextPageToken;
  protected $zoneType = Zone::class;
  protected $zoneDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(ListZonesResponse::class, 'Google_Service_TagManager_ListZonesResponse');
