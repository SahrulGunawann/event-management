<?php


namespace Google\Service\CloudDeploy;

class ToolVersionSupportedCondition extends \Google\Model
{
  
  public const TOOL_VERSION_SUPPORT_STATE_TOOL_VERSION_SUPPORT_STATE_UNSPECIFIED = 'TOOL_VERSION_SUPPORT_STATE_UNSPECIFIED';
  
  public const TOOL_VERSION_SUPPORT_STATE_TOOL_VERSION_SUPPORT_STATE_SUPPORTED = 'TOOL_VERSION_SUPPORT_STATE_SUPPORTED';
  
  public const TOOL_VERSION_SUPPORT_STATE_TOOL_VERSION_SUPPORT_STATE_MAINTENANCE_MODE = 'TOOL_VERSION_SUPPORT_STATE_MAINTENANCE_MODE';
  
  public const TOOL_VERSION_SUPPORT_STATE_TOOL_VERSION_SUPPORT_STATE_UNSUPPORTED = 'TOOL_VERSION_SUPPORT_STATE_UNSUPPORTED';
  
  public $maintenanceModeTime;
  
  public $status;
  
  public $supportExpirationTime;
  
  public $toolVersionSupportState;

  
  public function setMaintenanceModeTime($maintenanceModeTime)
  {
    $this->maintenanceModeTime = $maintenanceModeTime;
  }
  
  public function getMaintenanceModeTime()
  {
    return $this->maintenanceModeTime;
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
  
  public function setToolVersionSupportState($toolVersionSupportState)
  {
    $this->toolVersionSupportState = $toolVersionSupportState;
  }
  
  public function getToolVersionSupportState()
  {
    return $this->toolVersionSupportState;
  }
}


class_alias(ToolVersionSupportedCondition::class, 'Google_Service_CloudDeploy_ToolVersionSupportedCondition');
