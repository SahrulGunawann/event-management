<?php


namespace Google\Service\CloudWorkstations;

class BoostConfig extends \Google\Collection
{
  protected $collection_key = 'accelerators';
  protected $acceleratorsType = Accelerator::class;
  protected $acceleratorsDataType = 'array';
  
  public $bootDiskSizeGb;
  
  public $enableNestedVirtualization;
  
  public $id;
  
  public $machineType;
  
  public $poolSize;

  
  public function setAccelerators($accelerators)
  {
    $this->accelerators = $accelerators;
  }
  
  public function getAccelerators()
  {
    return $this->accelerators;
  }
  
  public function setBootDiskSizeGb($bootDiskSizeGb)
  {
    $this->bootDiskSizeGb = $bootDiskSizeGb;
  }
  
  public function getBootDiskSizeGb()
  {
    return $this->bootDiskSizeGb;
  }
  
  public function setEnableNestedVirtualization($enableNestedVirtualization)
  {
    $this->enableNestedVirtualization = $enableNestedVirtualization;
  }
  
  public function getEnableNestedVirtualization()
  {
    return $this->enableNestedVirtualization;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setPoolSize($poolSize)
  {
    $this->poolSize = $poolSize;
  }
  
  public function getPoolSize()
  {
    return $this->poolSize;
  }
}


class_alias(BoostConfig::class, 'Google_Service_CloudWorkstations_BoostConfig');
