<?php


namespace Google\Service\GKEHub;

class PolicyControllerMembershipSpec extends \Google\Model
{
  protected $policyControllerHubConfigType = PolicyControllerHubConfig::class;
  protected $policyControllerHubConfigDataType = '';
  
  public $version;

  
  public function setPolicyControllerHubConfig(PolicyControllerHubConfig $policyControllerHubConfig)
  {
    $this->policyControllerHubConfig = $policyControllerHubConfig;
  }
  
  public function getPolicyControllerHubConfig()
  {
    return $this->policyControllerHubConfig;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(PolicyControllerMembershipSpec::class, 'Google_Service_GKEHub_PolicyControllerMembershipSpec');
