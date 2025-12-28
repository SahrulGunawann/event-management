<?php


namespace Google\Service\GKEHub;

class PolicyControllerPolicyControllerHubState extends \Google\Model
{
  
  public $deploymentStates;
  protected $versionType = PolicyControllerPolicyControllerHubVersion::class;
  protected $versionDataType = '';

  
  public function setDeploymentStates($deploymentStates)
  {
    $this->deploymentStates = $deploymentStates;
  }
  
  public function getDeploymentStates()
  {
    return $this->deploymentStates;
  }
  
  public function setVersion(PolicyControllerPolicyControllerHubVersion $version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(PolicyControllerPolicyControllerHubState::class, 'Google_Service_GKEHub_PolicyControllerPolicyControllerHubState');
