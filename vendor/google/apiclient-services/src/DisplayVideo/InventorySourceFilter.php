<?php


namespace Google\Service\DisplayVideo;

class InventorySourceFilter extends \Google\Collection
{
  protected $collection_key = 'inventorySourceIds';
  
  public $inventorySourceIds;

  
  public function setInventorySourceIds($inventorySourceIds)
  {
    $this->inventorySourceIds = $inventorySourceIds;
  }
  
  public function getInventorySourceIds()
  {
    return $this->inventorySourceIds;
  }
}


class_alias(InventorySourceFilter::class, 'Google_Service_DisplayVideo_InventorySourceFilter');
