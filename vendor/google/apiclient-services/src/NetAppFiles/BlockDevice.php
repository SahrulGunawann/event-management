<?php


namespace Google\Service\NetAppFiles;

class BlockDevice extends \Google\Collection
{
  
  public const OS_TYPE_OS_TYPE_UNSPECIFIED = 'OS_TYPE_UNSPECIFIED';
  
  public const OS_TYPE_LINUX = 'LINUX';
  
  public const OS_TYPE_WINDOWS = 'WINDOWS';
  
  public const OS_TYPE_ESXI = 'ESXI';
  protected $collection_key = 'hostGroups';
  
  public $hostGroups;
  
  public $identifier;
  
  public $name;
  
  public $osType;
  
  public $sizeGib;

  
  public function setHostGroups($hostGroups)
  {
    $this->hostGroups = $hostGroups;
  }
  
  public function getHostGroups()
  {
    return $this->hostGroups;
  }
  
  public function setIdentifier($identifier)
  {
    $this->identifier = $identifier;
  }
  
  public function getIdentifier()
  {
    return $this->identifier;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOsType($osType)
  {
    $this->osType = $osType;
  }
  
  public function getOsType()
  {
    return $this->osType;
  }
  
  public function setSizeGib($sizeGib)
  {
    $this->sizeGib = $sizeGib;
  }
  
  public function getSizeGib()
  {
    return $this->sizeGib;
  }
}


class_alias(BlockDevice::class, 'Google_Service_NetAppFiles_BlockDevice');
