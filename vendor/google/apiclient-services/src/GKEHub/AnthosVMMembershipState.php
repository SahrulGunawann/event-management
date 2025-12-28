<?php


namespace Google\Service\GKEHub;

class AnthosVMMembershipState extends \Google\Collection
{
  protected $collection_key = 'subfeatureState';
  protected $localControllerStateType = LocalControllerState::class;
  protected $localControllerStateDataType = '';
  protected $subfeatureStateType = AnthosVMSubFeatureState::class;
  protected $subfeatureStateDataType = 'array';

  
  public function setLocalControllerState(LocalControllerState $localControllerState)
  {
    $this->localControllerState = $localControllerState;
  }
  
  public function getLocalControllerState()
  {
    return $this->localControllerState;
  }
  
  public function setSubfeatureState($subfeatureState)
  {
    $this->subfeatureState = $subfeatureState;
  }
  
  public function getSubfeatureState()
  {
    return $this->subfeatureState;
  }
}


class_alias(AnthosVMMembershipState::class, 'Google_Service_GKEHub_AnthosVMMembershipState');
