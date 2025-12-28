<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class InventoryTypeTargeting extends \Google\Collection
{
  protected $collection_key = 'inventoryTypes';
  
  public $inventoryTypes;

  
  public function setInventoryTypes($inventoryTypes)
  {
    $this->inventoryTypes = $inventoryTypes;
  }
  
  public function getInventoryTypes()
  {
    return $this->inventoryTypes;
  }
}


class_alias(InventoryTypeTargeting::class, 'Google_Service_AuthorizedBuyersMarketplace_InventoryTypeTargeting');
