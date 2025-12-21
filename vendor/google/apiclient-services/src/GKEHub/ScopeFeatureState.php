<?php


namespace Google\Service\GKEHub;

class ScopeFeatureState extends \Google\Model
{
  protected $stateType = FeatureState::class;
  protected $stateDataType = '';

  
  public function setState(FeatureState $state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(ScopeFeatureState::class, 'Google_Service_GKEHub_ScopeFeatureState');
