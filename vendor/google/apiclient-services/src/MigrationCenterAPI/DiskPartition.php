<?php


namespace Google\Service\MigrationCenterAPI;

class DiskPartition extends \Google\Model
{
  
  public $capacityBytes;
  
  public $fileSystem;
  
  public $freeBytes;
  
  public $mountPoint;
  protected $subPartitionsType = DiskPartitionList::class;
  protected $subPartitionsDataType = '';
  
  public $type;
  
  public $uuid;

  
  public function setCapacityBytes($capacityBytes)
  {
    $this->capacityBytes = $capacityBytes;
  }
  
  public function getCapacityBytes()
  {
    return $this->capacityBytes;
  }
  
  public function setFileSystem($fileSystem)
  {
    $this->fileSystem = $fileSystem;
  }
  
  public function getFileSystem()
  {
    return $this->fileSystem;
  }
  
  public function setFreeBytes($freeBytes)
  {
    $this->freeBytes = $freeBytes;
  }
  
  public function getFreeBytes()
  {
    return $this->freeBytes;
  }
  
  public function setMountPoint($mountPoint)
  {
    $this->mountPoint = $mountPoint;
  }
  
  public function getMountPoint()
  {
    return $this->mountPoint;
  }
  
  public function setSubPartitions(DiskPartitionList $subPartitions)
  {
    $this->subPartitions = $subPartitions;
  }
  
  public function getSubPartitions()
  {
    return $this->subPartitions;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUuid($uuid)
  {
    $this->uuid = $uuid;
  }
  
  public function getUuid()
  {
    return $this->uuid;
  }
}


class_alias(DiskPartition::class, 'Google_Service_MigrationCenterAPI_DiskPartition');
