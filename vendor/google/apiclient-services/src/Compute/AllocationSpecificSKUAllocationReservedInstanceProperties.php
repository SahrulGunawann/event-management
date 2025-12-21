<?php


namespace Google\Service\Compute;

class AllocationSpecificSKUAllocationReservedInstanceProperties extends \Google\Collection
{
  protected $collection_key = 'localSsds';
  protected $guestAcceleratorsType = AcceleratorConfig::class;
  protected $guestAcceleratorsDataType = 'array';
  protected $localSsdsType = AllocationSpecificSKUAllocationAllocatedInstancePropertiesReservedDisk::class;
  protected $localSsdsDataType = 'array';
  
  public $locationHint;
  
  public $machineType;
  
  public $minCpuPlatform;

  
  public function setGuestAccelerators($guestAccelerators)
  {
    $this->guestAccelerators = $guestAccelerators;
  }
  
  public function getGuestAccelerators()
  {
    return $this->guestAccelerators;
  }
  
  public function setLocalSsds($localSsds)
  {
    $this->localSsds = $localSsds;
  }
  
  public function getLocalSsds()
  {
    return $this->localSsds;
  }
  
  public function setLocationHint($locationHint)
  {
    $this->locationHint = $locationHint;
  }
  
  public function getLocationHint()
  {
    return $this->locationHint;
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
}


class_alias(AllocationSpecificSKUAllocationReservedInstanceProperties::class, 'Google_Service_Compute_AllocationSpecificSKUAllocationReservedInstanceProperties');
