<?php


namespace Google\Service\CloudDeploy;

class SkaffoldSupportedCondition extends \Google\Model
{
  
  public const SKAFFOLD_SUPPORT_STATE_SKAFFOLD_SUPPORT_STATE_UNSPECIFIED = 'SKAFFOLD_SUPPORT_STATE_UNSPECIFIED';
  
  public const SKAFFOLD_SUPPORT_STATE_SKAFFOLD_SUPPORT_STATE_SUPPORTED = 'SKAFFOLD_SUPPORT_STATE_SUPPORTED';
  
  public const SKAFFOLD_SUPPORT_STATE_SKAFFOLD_SUPPORT_STATE_MAINTENANCE_MODE = 'SKAFFOLD_SUPPORT_STATE_MAINTENANCE_MODE';
  
  public const SKAFFOLD_SUPPORT_STATE_SKAFFOLD_SUPPORT_STATE_UNSUPPORTED = 'SKAFFOLD_SUPPORT_STATE_UNSUPPORTED';
  
  public $maintenanceModeTime;
  
  public $skaffoldSupportState;
  
  public $status;
  
  public $supportExpirationTime;

  
  public function setMaintenanceModeTime($maintenanceModeTime)
  {
    $this->maintenanceModeTime = $maintenanceModeTime;
  }
  
  public function getMaintenanceModeTime()
  {
    return $this->maintenanceModeTime;
  }
  
  public function setSkaffoldSupportState($skaffoldSupportState)
  {
    $this->skaffoldSupportState = $skaffoldSupportState;
  }
  
  public function getSkaffoldSupportState()
  {
    return $this->skaffoldSupportState;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSupportExpirationTime($supportExpirationTime)
  {
    $this->supportExpirationTime = $supportExpirationTime;
  }
  
  public function getSupportExpirationTime()
  {
    return $this->supportExpirationTime;
  }
}


class_alias(SkaffoldSupportedCondition::class, 'Google_Service_CloudDeploy_SkaffoldSupportedCondition');
