<?php


namespace Google\Service\GKEHub;

class FeatureResourceState extends \Google\Model
{
  
  public $state;

  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(FeatureResourceState::class, 'Google_Service_GKEHub_FeatureResourceState');
