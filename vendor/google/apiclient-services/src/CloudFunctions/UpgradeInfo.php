<?php


namespace Google\Service\CloudFunctions;

class UpgradeInfo extends \Google\Model
{
  
  public const UPGRADE_STATE_UPGRADE_STATE_UNSPECIFIED = 'UPGRADE_STATE_UNSPECIFIED';
  
  public const UPGRADE_STATE_ELIGIBLE_FOR_2ND_GEN_UPGRADE = 'ELIGIBLE_FOR_2ND_GEN_UPGRADE';
  
  public const UPGRADE_STATE_INELIGIBLE_FOR_UPGRADE_UNTIL_REDEPLOYMENT = 'INELIGIBLE_FOR_UPGRADE_UNTIL_REDEPLOYMENT';
  
  public const UPGRADE_STATE_UPGRADE_OPERATION_IN_PROGRESS = 'UPGRADE_OPERATION_IN_PROGRESS';
  
  public const UPGRADE_STATE_SETUP_FUNCTION_UPGRADE_CONFIG_SUCCESSFUL = 'SETUP_FUNCTION_UPGRADE_CONFIG_SUCCESSFUL';
  
  public const UPGRADE_STATE_SETUP_FUNCTION_UPGRADE_CONFIG_ERROR = 'SETUP_FUNCTION_UPGRADE_CONFIG_ERROR';
  
  public const UPGRADE_STATE_ABORT_FUNCTION_UPGRADE_ERROR = 'ABORT_FUNCTION_UPGRADE_ERROR';
  
  public const UPGRADE_STATE_REDIRECT_FUNCTION_UPGRADE_TRAFFIC_SUCCESSFUL = 'REDIRECT_FUNCTION_UPGRADE_TRAFFIC_SUCCESSFUL';
  
  public const UPGRADE_STATE_REDIRECT_FUNCTION_UPGRADE_TRAFFIC_ERROR = 'REDIRECT_FUNCTION_UPGRADE_TRAFFIC_ERROR';
  
  public const UPGRADE_STATE_ROLLBACK_FUNCTION_UPGRADE_TRAFFIC_ERROR = 'ROLLBACK_FUNCTION_UPGRADE_TRAFFIC_ERROR';
  
  public const UPGRADE_STATE_COMMIT_FUNCTION_UPGRADE_ERROR = 'COMMIT_FUNCTION_UPGRADE_ERROR';
  
  public const UPGRADE_STATE_COMMIT_FUNCTION_UPGRADE_ERROR_ROLLBACK_SAFE = 'COMMIT_FUNCTION_UPGRADE_ERROR_ROLLBACK_SAFE';
  protected $buildConfigType = BuildConfig::class;
  protected $buildConfigDataType = '';
  protected $eventTriggerType = EventTrigger::class;
  protected $eventTriggerDataType = '';
  protected $serviceConfigType = ServiceConfig::class;
  protected $serviceConfigDataType = '';
  
  public $upgradeState;

  
  public function setBuildConfig(BuildConfig $buildConfig)
  {
    $this->buildConfig = $buildConfig;
  }
  
  public function getBuildConfig()
  {
    return $this->buildConfig;
  }
  
  public function setEventTrigger(EventTrigger $eventTrigger)
  {
    $this->eventTrigger = $eventTrigger;
  }
  
  public function getEventTrigger()
  {
    return $this->eventTrigger;
  }
  
  public function setServiceConfig(ServiceConfig $serviceConfig)
  {
    $this->serviceConfig = $serviceConfig;
  }
  
  public function getServiceConfig()
  {
    return $this->serviceConfig;
  }
  
  public function setUpgradeState($upgradeState)
  {
    $this->upgradeState = $upgradeState;
  }
  
  public function getUpgradeState()
  {
    return $this->upgradeState;
  }
}


class_alias(UpgradeInfo::class, 'Google_Service_CloudFunctions_UpgradeInfo');
