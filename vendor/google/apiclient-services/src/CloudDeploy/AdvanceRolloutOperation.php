<?php


namespace Google\Service\CloudDeploy;

class AdvanceRolloutOperation extends \Google\Model
{
  
  public $destinationPhase;
  
  public $rollout;
  
  public $sourcePhase;
  
  public $wait;

  
  public function setDestinationPhase($destinationPhase)
  {
    $this->destinationPhase = $destinationPhase;
  }
  
  public function getDestinationPhase()
  {
    return $this->destinationPhase;
  }
  
  public function setRollout($rollout)
  {
    $this->rollout = $rollout;
  }
  
  public function getRollout()
  {
    return $this->rollout;
  }
  
  public function setSourcePhase($sourcePhase)
  {
    $this->sourcePhase = $sourcePhase;
  }
  
  public function getSourcePhase()
  {
    return $this->sourcePhase;
  }
  
  public function setWait($wait)
  {
    $this->wait = $wait;
  }
  
  public function getWait()
  {
    return $this->wait;
  }
}


class_alias(AdvanceRolloutOperation::class, 'Google_Service_CloudDeploy_AdvanceRolloutOperation');
