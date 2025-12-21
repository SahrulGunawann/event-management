<?php


namespace Google\Service\Compute;

class ScalingScheduleStatus extends \Google\Model
{
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_OBSOLETE = 'OBSOLETE';
  
  public const STATE_READY = 'READY';
  
  public $lastStartTime;
  
  public $nextStartTime;
  
  public $state;

  
  public function setLastStartTime($lastStartTime)
  {
    $this->lastStartTime = $lastStartTime;
  }
  
  public function getLastStartTime()
  {
    return $this->lastStartTime;
  }
  
  public function setNextStartTime($nextStartTime)
  {
    $this->nextStartTime = $nextStartTime;
  }
  
  public function getNextStartTime()
  {
    return $this->nextStartTime;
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


class_alias(ScalingScheduleStatus::class, 'Google_Service_Compute_ScalingScheduleStatus');
