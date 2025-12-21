<?php


namespace Google\Service\OSConfig;

class ListInventoriesResponse extends \Google\Collection
{
  protected $collection_key = 'inventories';
  protected $inventoriesType = Inventory::class;
  protected $inventoriesDataType = 'array';
  
  public $nextPageToken;

  
  public function setInventories($inventories)
  {
    $this->inventories = $inventories;
  }
  
  public function getInventories()
  {
    return $this->inventories;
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


class_alias(ListInventoriesResponse::class, 'Google_Service_OSConfig_ListInventoriesResponse');
