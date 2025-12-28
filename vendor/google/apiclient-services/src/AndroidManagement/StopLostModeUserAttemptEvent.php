<?php


namespace Google\Service\AndroidManagement;

class StopLostModeUserAttemptEvent extends \Google\Model
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_ATTEMPT_SUCCEEDED = 'ATTEMPT_SUCCEEDED';
  
  public const STATUS_ATTEMPT_FAILED = 'ATTEMPT_FAILED';
  
  public $status;

  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(StopLostModeUserAttemptEvent::class, 'Google_Service_AndroidManagement_StopLostModeUserAttemptEvent');
