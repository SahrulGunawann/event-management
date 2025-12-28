<?php


namespace Google\Service\DisplayVideo;

class InventorySourceGroup extends \Google\Model
{
  
  public $displayName;
  
  public $inventorySourceGroupId;
  
  public $name;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setInventorySourceGroupId($inventorySourceGroupId)
  {
    $this->inventorySourceGroupId = $inventorySourceGroupId;
  }
  
  public function getInventorySourceGroupId()
  {
    return $this->inventorySourceGroupId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(InventorySourceGroup::class, 'Google_Service_DisplayVideo_InventorySourceGroup');
