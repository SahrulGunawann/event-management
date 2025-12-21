<?php


namespace Google\Service\DisplayVideo;

class ListInventorySourcesResponse extends \Google\Collection
{
  protected $collection_key = 'inventorySources';
  protected $inventorySourcesType = InventorySource::class;
  protected $inventorySourcesDataType = 'array';
  
  public $nextPageToken;

  
  public function setInventorySources($inventorySources)
  {
    $this->inventorySources = $inventorySources;
  }
  
  public function getInventorySources()
  {
    return $this->inventorySources;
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


class_alias(ListInventorySourcesResponse::class, 'Google_Service_DisplayVideo_ListInventorySourcesResponse');
