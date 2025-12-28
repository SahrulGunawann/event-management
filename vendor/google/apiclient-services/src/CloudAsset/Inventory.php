<?php


namespace Google\Service\CloudAsset;

class Inventory extends \Google\Model
{
  protected $itemsType = Item::class;
  protected $itemsDataType = 'map';
  
  public $name;
  protected $osInfoType = OsInfo::class;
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
  
  public function setOsInfo(OsInfo $osInfo)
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


class_alias(Inventory::class, 'Google_Service_CloudAsset_Inventory');
