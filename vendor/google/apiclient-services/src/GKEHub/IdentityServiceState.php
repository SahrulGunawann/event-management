<?php


namespace Google\Service\GKEHub;

class IdentityServiceState extends \Google\Model
{
  
  public const STATE_DEPLOYMENT_STATE_UNSPECIFIED = 'DEPLOYMENT_STATE_UNSPECIFIED';
  
  public const STATE_OK = 'OK';
  
  public const STATE_ERROR = 'ERROR';
  
  public $failureReason;
  
  public $installedVersion;
  protected $memberConfigType = IdentityServiceSpec::class;
  protected $memberConfigDataType = '';
  
  public $state;

  
  public function setFailureReason($failureReason)
  {
    $this->failureReason = $failureReason;
  }
  
  public function getFailureReason()
  {
    return $this->failureReason;
  }
  
  public function setInstalledVersion($installedVersion)
  {
    $this->installedVersion = $installedVersion;
  }
  
  public function getInstalledVersion()
  {
    return $this->installedVersion;
  }
  
  public function setMemberConfig(IdentityServiceSpec $memberConfig)
  {
    $this->memberConfig = $memberConfig;
  }
  
  public function getMemberConfig()
  {
    return $this->memberConfig;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(IdentityServiceState::class, 'Google_Service_GKEHub_IdentityServiceState');
