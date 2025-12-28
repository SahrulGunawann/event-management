<?php


namespace Google\Service\DisplayVideo;

class InventorySourceAssignedTargetingOptionDetails extends \Google\Model
{
  
  public $inventorySourceId;

  
  public function setInventorySourceId($inventorySourceId)
  {
    $this->inventorySourceId = $inventorySourceId;
  }
  
  public function getInventorySourceId()
  {
    return $this->inventorySourceId;
  }
}


class_alias(InventorySourceAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_InventorySourceAssignedTargetingOptionDetails');
