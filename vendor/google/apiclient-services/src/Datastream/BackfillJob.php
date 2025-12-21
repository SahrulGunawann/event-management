<?php


namespace Google\Service\Datastream;

class BackfillJob extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_NOT_STARTED = 'NOT_STARTED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_STOPPED = 'STOPPED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public const STATE_UNSUPPORTED = 'UNSUPPORTED';
  
  public const TRIGGER_TRIGGER_UNSPECIFIED = 'TRIGGER_UNSPECIFIED';
  
  public const TRIGGER_AUTOMATIC = 'AUTOMATIC';
  
  public const TRIGGER_MANUAL = 'MANUAL';
  protected $collection_key = 'errors';
  protected $errorsType = Error::class;
  protected $errorsDataType = 'array';
  
  public $lastEndTime;
  
  public $lastStartTime;
  
  public $state;
  
  public $trigger;

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setLastEndTime($lastEndTime)
  {
    $this->lastEndTime = $lastEndTime;
  }
  
  public function getLastEndTime()
  {
    return $this->lastEndTime;
  }
  
  public function setLastStartTime($lastStartTime)
  {
    $this->lastStartTime = $lastStartTime;
  }
  
  public function getLastStartTime()
  {
    return $this->lastStartTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTrigger($trigger)
  {
    $this->trigger = $trigger;
  }
  
  public function getTrigger()
  {
    return $this->trigger;
  }
}


class_alias(BackfillJob::class, 'Google_Service_Datastream_BackfillJob');
