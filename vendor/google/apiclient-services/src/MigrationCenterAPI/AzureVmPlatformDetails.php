<?php


namespace Google\Service\MigrationCenterAPI;

class AzureVmPlatformDetails extends \Google\Model
{
  
  public const HYPERTHREADING_HYPERTHREADING_STATUS_UNSPECIFIED = 'HYPERTHREADING_STATUS_UNSPECIFIED';
  
  public const HYPERTHREADING_HYPERTHREADING_STATUS_DISABLED = 'HYPERTHREADING_STATUS_DISABLED';
  
  public const HYPERTHREADING_HYPERTHREADING_STATUS_ENABLED = 'HYPERTHREADING_STATUS_ENABLED';
  
  public $hyperthreading;
  
  public $location;
  
  public $machineTypeLabel;
  
  public $provisioningState;

  
  public function setHyperthreading($hyperthreading)
  {
    $this->hyperthreading = $hyperthreading;
  }
  
  public function getHyperthreading()
  {
    return $this->hyperthreading;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setMachineTypeLabel($machineTypeLabel)
  {
    $this->machineTypeLabel = $machineTypeLabel;
  }
  
  public function getMachineTypeLabel()
  {
    return $this->machineTypeLabel;
  }
  
  public function setProvisioningState($provisioningState)
  {
    $this->provisioningState = $provisioningState;
  }
  
  public function getProvisioningState()
  {
    return $this->provisioningState;
  }
}


class_alias(AzureVmPlatformDetails::class, 'Google_Service_MigrationCenterAPI_AzureVmPlatformDetails');
