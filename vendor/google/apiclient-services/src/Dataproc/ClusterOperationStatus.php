<?php


namespace Google\Service\Dataproc;

class ClusterOperationStatus extends \Google\Model
{
  
  public const STATE_UNKNOWN = 'UNKNOWN';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_DONE = 'DONE';
  
  public $details;
  
  public $innerState;
  
  public $state;
  
  public $stateStartTime;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setInnerState($innerState)
  {
    $this->innerState = $innerState;
  }
  
  public function getInnerState()
  {
    return $this->innerState;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateStartTime($stateStartTime)
  {
    $this->stateStartTime = $stateStartTime;
  }
  
  public function getStateStartTime()
  {
    return $this->stateStartTime;
  }
}


class_alias(ClusterOperationStatus::class, 'Google_Service_Dataproc_ClusterOperationStatus');
