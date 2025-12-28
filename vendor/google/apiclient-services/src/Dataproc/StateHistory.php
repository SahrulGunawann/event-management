<?php


namespace Google\Service\Dataproc;

class StateHistory extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_CANCELLING = 'CANCELLING';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public $state;
  
  public $stateMessage;
  
  public $stateStartTime;

  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateMessage($stateMessage)
  {
    $this->stateMessage = $stateMessage;
  }
  
  public function getStateMessage()
  {
    return $this->stateMessage;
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


class_alias(StateHistory::class, 'Google_Service_Dataproc_StateHistory');
