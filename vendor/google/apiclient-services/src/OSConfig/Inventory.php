<?php


namespace Google\Service\OSConfig;

class Inventory extends \Google\Model
{
  protected $itemsType = InventoryItem::class;
  protected $itemsDataType = 'map';
  
  public $name;
  protected $osInfoType = InventoryOsInfo::class;
  protected $osInfoDataType = '';
  
  public $updateTime;

  
  public function setItems($items)
  {
    $this->items = $items;
  }
  
  public function getItems()
  {
    return $this->items;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOsInfo(InventoryOsInfo $osInfo)
  {
    $this->osInfo = $osInfo;
  }
  
  public function getOsInfo()
  {
    return $this->osInfo;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Inventory::class, 'Google_Service_OSConfig_Inventory');
