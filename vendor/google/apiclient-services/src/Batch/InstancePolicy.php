<?php


namespace Google\Service\Batch;

class InstancePolicy extends \Google\Collection
{
  
  public const PROVISIONING_MODEL_PROVISIONING_MODEL_UNSPECIFIED = 'PROVISIONING_MODEL_UNSPECIFIED';
  
  public const PROVISIONING_MODEL_STANDARD = 'STANDARD';
  
  public const PROVISIONING_MODEL_SPOT = 'SPOT';
  
  public const PROVISIONING_MODEL_PREEMPTIBLE = 'PREEMPTIBLE';
  
  public const PROVISIONING_MODEL_RESERVATION_BOUND = 'RESERVATION_BOUND';
  
  public const PROVISIONING_MODEL_FLEX_START = 'FLEX_START';
  protected $collection_key = 'disks';
  protected $acceleratorsType = Accelerator::class;
  protected $acceleratorsDataType = 'array';
  protected $bootDiskType = Disk::class;
  protected $bootDiskDataType = '';
  protected $disksType = AttachedDisk::class;
  protected $disksDataType = 'array';
  
  public $machineType;
  
  public $minCpuPlatform;
  
  public $provisioningModel;
  
  public $reservation;

  
  public function setAccelerators($accelerators)
  {
    $this->accelerators = $accelerators;
  }
  
  public function getAccelerators()
  {
    return $this->accelerators;
  }
  
  public function setBootDisk(Disk $bootDisk)
  {
    $this->bootDisk = $bootDisk;
  }
  
  public function getBootDisk()
  {
    return $this->bootDisk;
  }
  
  public function setDisks($disks)
  {
    $this->disks = $disks;
  }
  
  public function getDisks()
  {
    return $this->disks;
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
  
  public function setProvisioningModel($provisioningModel)
  {
    $this->provisioningModel = $provisioningModel;
  }
  
  public function getProvisioningModel()
  {
    return $this->provisioningModel;
  }
  
  public function setReservation($reservation)
  {
    $this->reservation = $reservation;
  }
  
  public function getReservation()
  {
    return $this->reservation;
  }
}


class_alias(InstancePolicy::class, 'Google_Service_Batch_InstancePolicy');
