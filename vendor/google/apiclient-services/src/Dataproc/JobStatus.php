<?php


namespace Google\Service\Dataproc;

class JobStatus extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_SETUP_DONE = 'SETUP_DONE';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_CANCEL_PENDING = 'CANCEL_PENDING';
  
  public const STATE_CANCEL_STARTED = 'CANCEL_STARTED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_DONE = 'DONE';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_ATTEMPT_FAILURE = 'ATTEMPT_FAILURE';
  
  public const SUBSTATE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const SUBSTATE_SUBMITTED = 'SUBMITTED';
  
  public const SUBSTATE_QUEUED = 'QUEUED';
  
  public const SUBSTATE_STALE_STATUS = 'STALE_STATUS';
  
  public $details;
  
  public $state;
  
  public $stateStartTime;
  
  public $substate;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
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
  
  public function setSubstate($substate)
  {
    $this->substate = $substate;
  }
  
  public function getSubstate()
  {
    return $this->substate;
  }
}


class_alias(JobStatus::class, 'Google_Service_Dataproc_JobStatus');
