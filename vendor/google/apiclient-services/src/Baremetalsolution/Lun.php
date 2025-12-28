<?php


namespace Google\Service\Baremetalsolution;

class Lun extends \Google\Collection
{
  
  public const MULTIPROTOCOL_TYPE_MULTIPROTOCOL_TYPE_UNSPECIFIED = 'MULTIPROTOCOL_TYPE_UNSPECIFIED';
  
  public const MULTIPROTOCOL_TYPE_LINUX = 'LINUX';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_COOL_OFF = 'COOL_OFF';
  
  public const STORAGE_TYPE_STORAGE_TYPE_UNSPECIFIED = 'STORAGE_TYPE_UNSPECIFIED';
  
  public const STORAGE_TYPE_SSD = 'SSD';
  
  public const STORAGE_TYPE_HDD = 'HDD';
  protected $collection_key = 'instances';
  
  public $bootLun;
  
  public $expireTime;
  
  public $id;
  
  public $instances;
  
  public $multiprotocolType;
  
  public $name;
  
  public $shareable;
  
  public $sizeGb;
  
  public $state;
  
  public $storageType;
  
  public $storageVolume;
  
  public $wwid;

  
  public function setBootLun($bootLun)
  {
    $this->bootLun = $bootLun;
  }
  
  public function getBootLun()
  {
    return $this->bootLun;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setMultiprotocolType($multiprotocolType)
  {
    $this->multiprotocolType = $multiprotocolType;
  }
  
  public function getMultiprotocolType()
  {
    return $this->multiprotocolType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setShareable($shareable)
  {
    $this->shareable = $shareable;
  }
  
  public function getShareable()
  {
    return $this->shareable;
  }
  
  public function setSizeGb($sizeGb)
  {
    $this->sizeGb = $sizeGb;
  }
  
  public function getSizeGb()
  {
    return $this->sizeGb;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStorageType($storageType)
  {
    $this->storageType = $storageType;
  }
  
  public function getStorageType()
  {
    return $this->storageType;
  }
  
  public function setStorageVolume($storageVolume)
  {
    $this->storageVolume = $storageVolume;
  }
  
  public function getStorageVolume()
  {
    return $this->storageVolume;
  }
  
  public function setWwid($wwid)
  {
    $this->wwid = $wwid;
  }
  
  public function getWwid()
  {
    return $this->wwid;
  }
}


class_alias(Lun::class, 'Google_Service_Baremetalsolution_Lun');
