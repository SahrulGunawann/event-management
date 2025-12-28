<?php


namespace Google\Service\GKEHub;

class IdentityServiceMembershipState extends \Google\Model
{
  
  public $failureReason;
  
  public $installedVersion;
  protected $memberConfigType = IdentityServiceMembershipSpec::class;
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
  
  public function setMemberConfig(IdentityServiceMembershipSpec $memberConfig)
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


class_alias(IdentityServiceMembershipState::class, 'Google_Service_GKEHub_IdentityServiceMembershipState');
