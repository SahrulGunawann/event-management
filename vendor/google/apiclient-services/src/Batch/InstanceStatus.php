<?php


namespace Google\Service\Batch;

class InstanceStatus extends \Google\Model
{
  
  public const PROVISIONING_MODEL_PROVISIONING_MODEL_UNSPECIFIED = 'PROVISIONING_MODEL_UNSPECIFIED';
  
  public const PROVISIONING_MODEL_STANDARD = 'STANDARD';
  
  public const PROVISIONING_MODEL_SPOT = 'SPOT';
  
  public const PROVISIONING_MODEL_PREEMPTIBLE = 'PREEMPTIBLE';
  
  public const PROVISIONING_MODEL_RESERVATION_BOUND = 'RESERVATION_BOUND';
  
  public const PROVISIONING_MODEL_FLEX_START = 'FLEX_START';
  protected $bootDiskType = Disk::class;
  protected $bootDiskDataType = '';
  
  public $machineType;
  
  public $provisioningModel;
  
  public $taskPack;

  
  public function setBootDisk(Disk $bootDisk)
  {
    $this->bootDisk = $bootDisk;
  }
  
  public function getBootDisk()
  {
    return $this->bootDisk;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setProvisioningModel($provisioningModel)
  {
    $this->provisioningModel = $provisioningModel;
  }
  
  public function getProvisioningModel()
  {
    return $this->provisioningModel;
  }
  
  public function setTaskPack($taskPack)
  {
    $this->taskPack = $taskPack;
  }
  
  public function getTaskPack()
  {
    return $this->taskPack;
  }
}


class_alias(InstanceStatus::class, 'Google_Service_Batch_InstanceStatus');
