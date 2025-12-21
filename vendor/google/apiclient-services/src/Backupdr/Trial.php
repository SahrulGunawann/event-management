<?php


namespace Google\Service\Backupdr;

class Trial extends \Google\Model
{
  
  public const END_REASON_END_REASON_UNSPECIFIED = 'END_REASON_UNSPECIFIED';
  
  public const END_REASON_MOVE_TO_PAID = 'MOVE_TO_PAID';
  
  public const END_REASON_DISCONTINUED = 'DISCONTINUED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_SUBSCRIBED = 'SUBSCRIBED';
  
  public const STATE_UNSUBSCRIBED = 'UNSUBSCRIBED';
  
  public const STATE_EXPIRED = 'EXPIRED';
  
  public const STATE_ELIGIBLE = 'ELIGIBLE';
  
  public const STATE_NOT_ELIGIBLE = 'NOT_ELIGIBLE';
  
  public $endReason;
  
  public $endTime;
  
  public $name;
  
  public $startTime;
  
  public $state;

  
  public function setEndReason($endReason)
  {
    $this->endReason = $endReason;
  }
  
  public function getEndReason()
  {
    return $this->endReason;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(Trial::class, 'Google_Service_Backupdr_Trial');
