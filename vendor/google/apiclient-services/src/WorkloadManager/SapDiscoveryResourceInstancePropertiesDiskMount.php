<?php


namespace Google\Service\WorkloadManager;

class SapDiscoveryResourceInstancePropertiesDiskMount extends \Google\Collection
{
  protected $collection_key = 'diskNames';
  
  public $diskNames;
  
  public $mountPoint;
  
  public $name;

  
  public function setDiskNames($diskNames)
  {
    $this->diskNames = $diskNames;
  }
  
  public function getDiskNames()
  {
    return $this->diskNames;
  }
  
  public function setMountPoint($mountPoint)
  {
    $this->mountPoint = $mountPoint;
  }
  
  public function getMountPoint()
  {
    return $this->mountPoint;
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


class_alias(SapDiscoveryResourceInstancePropertiesDiskMount::class, 'Google_Service_WorkloadManager_SapDiscoveryResourceInstancePropertiesDiskMount');
