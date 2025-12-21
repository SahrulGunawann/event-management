<?php


namespace Google\Service\CloudDeploy;

class RetryAttempt extends \Google\Model
{
  
  public const STATE_REPAIR_STATE_UNSPECIFIED = 'REPAIR_STATE_UNSPECIFIED';
  
  public const STATE_REPAIR_STATE_SUCCEEDED = 'REPAIR_STATE_SUCCEEDED';
  
  public const STATE_REPAIR_STATE_CANCELLED = 'REPAIR_STATE_CANCELLED';
  
  public const STATE_REPAIR_STATE_FAILED = 'REPAIR_STATE_FAILED';
  
  public const STATE_REPAIR_STATE_IN_PROGRESS = 'REPAIR_STATE_IN_PROGRESS';
  
  public const STATE_REPAIR_STATE_PENDING = 'REPAIR_STATE_PENDING';
  
  public const STATE_REPAIR_STATE_ABORTED = 'REPAIR_STATE_ABORTED';
  
  public $attempt;
  
  public $state;
  
  public $stateDesc;
  
  public $wait;

  
  public function setAttempt($attempt)
  {
    $this->attempt = $attempt;
  }
  
  public function getAttempt()
  {
    return $this->attempt;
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
  
  public function setWait($wait)
  {
    $this->wait = $wait;
  }
  
  public function getWait()
  {
    return $this->wait;
  }
}


class_alias(RetryAttempt::class, 'Google_Service_CloudDeploy_RetryAttempt');
