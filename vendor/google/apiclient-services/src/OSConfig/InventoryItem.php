<?php


namespace Google\Service\OSConfig;

class InventoryItem extends \Google\Model
{
  protected $availablePackageType = InventorySoftwarePackage::class;
  protected $availablePackageDataType = '';
  
  public $createTime;
  
  public $id;
  protected $installedPackageType = InventorySoftwarePackage::class;
  protected $installedPackageDataType = '';
  
  public $originType;
  
  public $type;
  
  public $updateTime;

  
  public function setAvailablePackage(InventorySoftwarePackage $availablePackage)
  {
    $this->availablePackage = $availablePackage;
  }
  
  public function getAvailablePackage()
  {
    return $this->availablePackage;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInstalledPackage(InventorySoftwarePackage $installedPackage)
  {
    $this->installedPackage = $installedPackage;
  }
  
  public function getInstalledPackage()
  {
    return $this->installedPackage;
  }
  
  public function setOriginType($originType)
  {
    $this->originType = $originType;
  }
  
  public function getOriginType()
  {
    return $this->originType;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(InventoryItem::class, 'Google_Service_OSConfig_InventoryItem');
