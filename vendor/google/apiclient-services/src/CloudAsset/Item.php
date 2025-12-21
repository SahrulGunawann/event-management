<?php


namespace Google\Service\CloudAsset;

class Item extends \Google\Model
{
  
  public const ORIGIN_TYPE_ORIGIN_TYPE_UNSPECIFIED = 'ORIGIN_TYPE_UNSPECIFIED';
  
  public const ORIGIN_TYPE_INVENTORY_REPORT = 'INVENTORY_REPORT';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_INSTALLED_PACKAGE = 'INSTALLED_PACKAGE';
  
  public const TYPE_AVAILABLE_PACKAGE = 'AVAILABLE_PACKAGE';
  protected $availablePackageType = SoftwarePackage::class;
  protected $availablePackageDataType = '';
  
  public $createTime;
  
  public $id;
  protected $installedPackageType = SoftwarePackage::class;
  protected $installedPackageDataType = '';
  
  public $originType;
  
  public $type;
  
  public $updateTime;

  
  public function setAvailablePackage(SoftwarePackage $availablePackage)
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
  
  public function setInstalledPackage(SoftwarePackage $installedPackage)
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


class_alias(Item::class, 'Google_Service_CloudAsset_Item');
