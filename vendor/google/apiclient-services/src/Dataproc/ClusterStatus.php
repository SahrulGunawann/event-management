<?php


namespace Google\Service\Dataproc;

class ClusterStatus extends \Google\Model
{
  
  public const STATE_UNKNOWN = 'UNKNOWN';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_ERROR_DUE_TO_UPDATE = 'ERROR_DUE_TO_UPDATE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_STOPPING = 'STOPPING';
  
  public const STATE_STOPPED = 'STOPPED';
  
  public const STATE_STARTING = 'STARTING';
  
  public const STATE_REPAIRING = 'REPAIRING';
  
  public const STATE_SCHEDULED = 'SCHEDULED';
  
  public const SUBSTATE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const SUBSTATE_UNHEALTHY = 'UNHEALTHY';
  
  public const SUBSTATE_STALE_STATUS = 'STALE_STATUS';
  
  public $detail;
  
  public $state;
  
  public $stateStartTime;
  
  public $substate;

  
  public function setDetail($detail)
  {
    $this->detail = $detail;
  }
  
  public function getDetail()
  {
    return $this->detail;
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


class_alias(ClusterStatus::class, 'Google_Service_Dataproc_ClusterStatus');
