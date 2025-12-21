<?php


namespace Google\Service\MigrationCenterAPI;

class ComputeEngineShapeDescriptor extends \Google\Collection
{
  protected $collection_key = 'storage';
  
  public $logicalCoreCount;
  
  public $machineType;
  
  public $memoryMb;
  
  public $physicalCoreCount;
  
  public $series;
  protected $storageType = ComputeStorageDescriptor::class;
  protected $storageDataType = 'array';

  
  public function setLogicalCoreCount($logicalCoreCount)
  {
    $this->logicalCoreCount = $logicalCoreCount;
  }
  
  public function getLogicalCoreCount()
  {
    return $this->logicalCoreCount;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setMemoryMb($memoryMb)
  {
    $this->memoryMb = $memoryMb;
  }
  
  public function getMemoryMb()
  {
    return $this->memoryMb;
  }
  
  public function setPhysicalCoreCount($physicalCoreCount)
  {
    $this->physicalCoreCount = $physicalCoreCount;
  }
  
  public function getPhysicalCoreCount()
  {
    return $this->physicalCoreCount;
  }
  
  public function setSeries($series)
  {
    $this->series = $series;
  }
  
  public function getSeries()
  {
    return $this->series;
  }
  
  public function setStorage($storage)
  {
    $this->storage = $storage;
  }
  
  public function getStorage()
  {
    return $this->storage;
  }
}


class_alias(ComputeEngineShapeDescriptor::class, 'Google_Service_MigrationCenterAPI_ComputeEngineShapeDescriptor');
