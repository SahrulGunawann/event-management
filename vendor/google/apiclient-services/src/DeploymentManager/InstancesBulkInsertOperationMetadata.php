<?php


namespace Google\Service\DeploymentManager;

class InstancesBulkInsertOperationMetadata extends \Google\Model
{
  
  public $machineType;
  protected $perLocationStatusType = BulkInsertOperationStatus::class;
  protected $perLocationStatusDataType = 'map';

  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setPerLocationStatus($perLocationStatus)
  {
    $this->perLocationStatus = $perLocationStatus;
  }
  
  public function getPerLocationStatus()
  {
    return $this->perLocationStatus;
  }
}


class_alias(InstancesBulkInsertOperationMetadata::class, 'Google_Service_DeploymentManager_InstancesBulkInsertOperationMetadata');
