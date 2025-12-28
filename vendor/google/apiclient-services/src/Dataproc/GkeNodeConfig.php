<?php


namespace Google\Service\Dataproc;

class GkeNodeConfig extends \Google\Collection
{
  protected $collection_key = 'accelerators';
  protected $acceleratorsType = GkeNodePoolAcceleratorConfig::class;
  protected $acceleratorsDataType = 'array';
  
  public $bootDiskKmsKey;
  
  public $localSsdCount;
  
  public $machineType;
  
  public $minCpuPlatform;
  
  public $preemptible;
  
  public $spot;

  
  public function setAccelerators($accelerators)
  {
    $this->accelerators = $accelerators;
  }
  
  public function getAccelerators()
  {
    return $this->accelerators;
  }
  
  public function setBootDiskKmsKey($bootDiskKmsKey)
  {
    $this->bootDiskKmsKey = $bootDiskKmsKey;
  }
  
  public function getBootDiskKmsKey()
  {
    return $this->bootDiskKmsKey;
  }
  
  public function setLocalSsdCount($localSsdCount)
  {
    $this->localSsdCount = $localSsdCount;
  }
  
  public function getLocalSsdCount()
  {
    return $this->localSsdCount;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setMinCpuPlatform($minCpuPlatform)
  {
    $this->minCpuPlatform = $minCpuPlatform;
  }
  
  public function getMinCpuPlatform()
  {
    return $this->minCpuPlatform;
  }
  
  public function setPreemptible($preemptible)
  {
    $this->preemptible = $preemptible;
  }
  
  public function getPreemptible()
  {
    return $this->preemptible;
  }
  
  public function setSpot($spot)
  {
    $this->spot = $spot;
  }
  
  public function getSpot()
  {
    return $this->spot;
  }
}


class_alias(GkeNodeConfig::class, 'Google_Service_Dataproc_GkeNodeConfig');
