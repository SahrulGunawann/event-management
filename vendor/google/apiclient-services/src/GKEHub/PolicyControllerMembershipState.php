<?php


namespace Google\Service\GKEHub;

class PolicyControllerMembershipState extends \Google\Model
{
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


class_alias(PolicyControllerMembershipState::class, 'Google_Service_GKEHub_PolicyControllerMembershipState');
