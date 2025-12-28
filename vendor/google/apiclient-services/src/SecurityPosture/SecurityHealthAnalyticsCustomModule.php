<?php


namespace Google\Service\SecurityPosture;

class SecurityHealthAnalyticsCustomModule extends \Google\Model
{
  
  public const MODULE_ENABLEMENT_STATE_ENABLEMENT_STATE_UNSPECIFIED = 'ENABLEMENT_STATE_UNSPECIFIED';
  
  public const MODULE_ENABLEMENT_STATE_ENABLED = 'ENABLED';
  
  public const MODULE_ENABLEMENT_STATE_DISABLED = 'DISABLED';
  protected $configType = CustomConfig::class;
  protected $configDataType = '';
  
  public $displayName;
  
  public $id;
  
  public $moduleEnablementState;

  
  public function setConfig(CustomConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setModuleEnablementState($moduleEnablementState)
  {
    $this->moduleEnablementState = $moduleEnablementState;
  }
  
  public function getModuleEnablementState()
  {
    return $this->moduleEnablementState;
  }
}


class_alias(SecurityHealthAnalyticsCustomModule::class, 'Google_Service_SecurityPosture_SecurityHealthAnalyticsCustomModule');
