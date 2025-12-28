<?php


namespace Google\Service\MigrationCenterAPI;

class AwsEc2PlatformDetails extends \Google\Model
{
  
  public const HYPERTHREADING_HYPERTHREADING_STATUS_UNSPECIFIED = 'HYPERTHREADING_STATUS_UNSPECIFIED';
  
  public const HYPERTHREADING_HYPERTHREADING_STATUS_DISABLED = 'HYPERTHREADING_STATUS_DISABLED';
  
  public const HYPERTHREADING_HYPERTHREADING_STATUS_ENABLED = 'HYPERTHREADING_STATUS_ENABLED';
  
  public $hyperthreading;
  
  public $location;
  
  public $machineTypeLabel;

  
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
}


class_alias(AwsEc2PlatformDetails::class, 'Google_Service_MigrationCenterAPI_AwsEc2PlatformDetails');
