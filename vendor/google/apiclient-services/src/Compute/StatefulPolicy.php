<?php


namespace Google\Service\Compute;

class StatefulPolicy extends \Google\Model
{
  protected $preservedStateType = StatefulPolicyPreservedState::class;
  protected $preservedStateDataType = '';

  
  public function setPreservedState(StatefulPolicyPreservedState $preservedState)
  {
    $this->preservedState = $preservedState;
  }
  
  public function getPreservedState()
  {
    return $this->preservedState;
  }
}


class_alias(StatefulPolicy::class, 'Google_Service_Compute_StatefulPolicy');
