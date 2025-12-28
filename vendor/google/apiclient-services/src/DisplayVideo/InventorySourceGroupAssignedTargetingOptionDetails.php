<?php


namespace Google\Service\DisplayVideo;

class InventorySourceGroupAssignedTargetingOptionDetails extends \Google\Model
{
  
  public $inventorySourceGroupId;

  
  public function setInventorySourceGroupId($inventorySourceGroupId)
  {
    $this->inventorySourceGroupId = $inventorySourceGroupId;
  }
  
  public function getInventorySourceGroupId()
  {
    return $this->inventorySourceGroupId;
  }
}


class_alias(InventorySourceGroupAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_InventorySourceGroupAssignedTargetingOptionDetails');
