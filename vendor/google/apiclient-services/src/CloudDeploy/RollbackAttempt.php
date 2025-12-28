<?php


namespace Google\Service\CloudDeploy;

class RollbackAttempt extends \Google\Model
{
  
  public const STATE_REPAIR_STATE_UNSPECIFIED = 'REPAIR_STATE_UNSPECIFIED';
  
  public const STATE_REPAIR_STATE_SUCCEEDED = 'REPAIR_STATE_SUCCEEDED';
  
  public const STATE_REPAIR_STATE_CANCELLED = 'REPAIR_STATE_CANCELLED';
  
  public const STATE_REPAIR_STATE_FAILED = 'REPAIR_STATE_FAILED';
  
  public const STATE_REPAIR_STATE_IN_PROGRESS = 'REPAIR_STATE_IN_PROGRESS';
  
  public const STATE_REPAIR_STATE_PENDING = 'REPAIR_STATE_PENDING';
  
  public const STATE_REPAIR_STATE_ABORTED = 'REPAIR_STATE_ABORTED';
  
  public $destinationPhase;
  
  public $disableRollbackIfRolloutPending;
  
  public $rolloutId;
  
  public $state;
  
  public $stateDesc;

  
  public function setDestinationPhase($destinationPhase)
  {
    $this->destinationPhase = $destinationPhase;
  }
  
  public function getDestinationPhase()
  {
    return $this->destinationPhase;
  }
  
  public function setDisableRollbackIfRolloutPending($disableRollbackIfRolloutPending)
  {
    $this->disableRollbackIfRolloutPending = $disableRollbackIfRolloutPending;
  }
  
  public function getDisableRollbackIfRolloutPending()
  {
    return $this->disableRollbackIfRolloutPending;
  }
  
  public function setRolloutId($rolloutId)
  {
    $this->rolloutId = $rolloutId;
  }
  
  public function getRolloutId()
  {
    return $this->rolloutId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateDesc($stateDesc)
  {
    $this->stateDesc = $stateDesc;
  }
  
  public function getStateDesc()
  {
    return $this->stateDesc;
  }
}


class_alias(RollbackAttempt::class, 'Google_Service_CloudDeploy_RollbackAttempt');
