<?php


namespace Google\Service\DataFusion;

class MaintenanceEvent extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_SCHEDULED = 'SCHEDULED';
  
  public const STATE_STARTED = 'STARTED';
  
  public const STATE_COMPLETED = 'COMPLETED';
  
  public $endTime;
  
  public $startTime;
  
  public $state;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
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


class_alias(MaintenanceEvent::class, 'Google_Service_DataFusion_MaintenanceEvent');
