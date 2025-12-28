<?php


namespace Google\Service\ShoppingContent;

class LocationIdSet extends \Google\Collection
{
  protected $collection_key = 'locationIds';
  
  public $locationIds;

  
  public function setLocationIds($locationIds)
  {
    $this->locationIds = $locationIds;
  }
  
  public function getLocationIds()
  {
    return $this->locationIds;
  }
}


class_alias(LocationIdSet::class, 'Google_Service_ShoppingContent_LocationIdSet');
