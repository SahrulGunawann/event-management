<?php


namespace Google\Service\DisplayVideo;

class EnvironmentAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const ENVIRONMENT_ENVIRONMENT_UNSPECIFIED = 'ENVIRONMENT_UNSPECIFIED';
  
  public const ENVIRONMENT_ENVIRONMENT_WEB_OPTIMIZED = 'ENVIRONMENT_WEB_OPTIMIZED';
  
  public const ENVIRONMENT_ENVIRONMENT_WEB_NOT_OPTIMIZED = 'ENVIRONMENT_WEB_NOT_OPTIMIZED';
  
  public const ENVIRONMENT_ENVIRONMENT_APP = 'ENVIRONMENT_APP';
  
  public $environment;

  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
}


class_alias(EnvironmentAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_EnvironmentAssignedTargetingOptionDetails');
