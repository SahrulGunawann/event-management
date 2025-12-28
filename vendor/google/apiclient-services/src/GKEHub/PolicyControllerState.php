<?php


namespace Google\Service\GKEHub;

class PolicyControllerState extends \Google\Model
{
  
  public const STATE_LIFECYCLE_STATE_UNSPECIFIED = 'LIFECYCLE_STATE_UNSPECIFIED';
  
  public const STATE_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const STATE_INSTALLING = 'INSTALLING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DECOMMISSIONING = 'DECOMMISSIONING';
  
  public const STATE_CLUSTER_ERROR = 'CLUSTER_ERROR';
  
  public const STATE_HUB_ERROR = 'HUB_ERROR';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  
  public const STATE_DETACHED = 'DETACHED';
  protected $componentStatesType = PolicyControllerOnClusterState::class;
  protected $componentStatesDataType = 'map';
  protected $policyContentStateType = PolicyControllerPolicyContentState::class;
  protected $policyContentStateDataType = '';
  
  public $state;

  
  public function setComponentStates($componentStates)
  {
    $this->componentStates = $componentStates;
  }
  
  public function getComponentStates()
  {
    return $this->componentStates;
  }
  
  public function setPolicyContentState(PolicyControllerPolicyContentState $policyContentState)
  {
    $this->policyContentState = $policyContentState;
  }
  
  public function getPolicyContentState()
  {
    return $this->policyContentState;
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


class_alias(PolicyControllerState::class, 'Google_Service_GKEHub_PolicyControllerState');
