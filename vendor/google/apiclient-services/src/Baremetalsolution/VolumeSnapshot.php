<?php


namespace Google\Service\Baremetalsolution;

class VolumeSnapshot extends \Google\Model
{
  
  public const TYPE_SNAPSHOT_TYPE_UNSPECIFIED = 'SNAPSHOT_TYPE_UNSPECIFIED';
  
  public const TYPE_AD_HOC = 'AD_HOC';
  
  public const TYPE_SCHEDULED = 'SCHEDULED';
  
  public $createTime;
  
  public $description;
  
  public $id;
  
  public $name;
  
  public $storageVolume;
  
  public $type;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStorageVolume($storageVolume)
  {
    $this->storageVolume = $storageVolume;
  }
  
  public function getStorageVolume()
  {
    return $this->storageVolume;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(VolumeSnapshot::class, 'Google_Service_Baremetalsolution_VolumeSnapshot');
