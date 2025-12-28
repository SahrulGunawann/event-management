<?php


namespace Google\Service\SecurityPosture;

class SecurityHealthAnalyticsModule extends \Google\Model
{
  
  public const MODULE_ENABLEMENT_STATE_ENABLEMENT_STATE_UNSPECIFIED = 'ENABLEMENT_STATE_UNSPECIFIED';
  
  public const MODULE_ENABLEMENT_STATE_ENABLED = 'ENABLED';
  
  public const MODULE_ENABLEMENT_STATE_DISABLED = 'DISABLED';
  
  public $moduleEnablementState;
  
  public $moduleName;

  
  public function setModuleEnablementState($moduleEnablementState)
  {
    $this->moduleEnablementState = $moduleEnablementState;
  }
  
  public function getModuleEnablementState()
  {
    return $this->moduleEnablementState;
  }
  
  public function setModuleName($moduleName)
  {
    $this->moduleName = $moduleName;
  }
  
  public function getModuleName()
  {
    return $this->moduleName;
  }
}


class_alias(SecurityHealthAnalyticsModule::class, 'Google_Service_SecurityPosture_SecurityHealthAnalyticsModule');
