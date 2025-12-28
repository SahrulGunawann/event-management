<?php


namespace Google\Service\MigrationCenterAPI;

class DatabaseDeploymentTopology extends \Google\Collection
{
  protected $collection_key = 'instances';
  
  public $coreCount;
  
  public $coreLimit;
  
  public $diskAllocatedBytes;
  
  public $diskUsedBytes;
  protected $instancesType = DatabaseInstance::class;
  protected $instancesDataType = 'array';
  
  public $memoryBytes;
  
  public $memoryLimitBytes;
  
  public $physicalCoreCount;
  
  public $physicalCoreLimit;

  
  public function setCoreCount($coreCount)
  {
    $this->coreCount = $coreCount;
  }
  
  public function getCoreCount()
  {
    return $this->coreCount;
  }
  
  public function setCoreLimit($coreLimit)
  {
    $this->coreLimit = $coreLimit;
  }
  
  public function getCoreLimit()
  {
    return $this->coreLimit;
  }
  
  public function setDiskAllocatedBytes($diskAllocatedBytes)
  {
    $this->diskAllocatedBytes = $diskAllocatedBytes;
  }
  
  public function getDiskAllocatedBytes()
  {
    return $this->diskAllocatedBytes;
  }
  
  public function setDiskUsedBytes($diskUsedBytes)
  {
    $this->diskUsedBytes = $diskUsedBytes;
  }
  
  public function getDiskUsedBytes()
  {
    return $this->diskUsedBytes;
  }
  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setMemoryBytes($memoryBytes)
  {
    $this->memoryBytes = $memoryBytes;
  }
  
  public function getMemoryBytes()
  {
    return $this->memoryBytes;
  }
  
  public function setMemoryLimitBytes($memoryLimitBytes)
  {
    $this->memoryLimitBytes = $memoryLimitBytes;
  }
  
  public function getMemoryLimitBytes()
  {
    return $this->memoryLimitBytes;
  }
  
  public function setPhysicalCoreCount($physicalCoreCount)
  {
    $this->physicalCoreCount = $physicalCoreCount;
  }
  
  public function getPhysicalCoreCount()
  {
    return $this->physicalCoreCount;
  }
  
  public function setPhysicalCoreLimit($physicalCoreLimit)
  {
    $this->physicalCoreLimit = $physicalCoreLimit;
  }
  
  public function getPhysicalCoreLimit()
  {
    return $this->physicalCoreLimit;
  }
}


class_alias(DatabaseDeploymentTopology::class, 'Google_Service_MigrationCenterAPI_DatabaseDeploymentTopology');
