<?php


namespace Google\Service\CloudAlloyDBAdmin;

class StageSchedule extends \Google\Model
{
  
  public $actualEndTime;
  
  public $actualStartTime;
  
  public $estimatedEndTime;
  
  public $estimatedStartTime;

  
  public function setActualEndTime($actualEndTime)
  {
    $this->actualEndTime = $actualEndTime;
  }
  
  public function getActualEndTime()
  {
    return $this->actualEndTime;
  }
  
  public function setActualStartTime($actualStartTime)
  {
    $this->actualStartTime = $actualStartTime;
  }
  
  public function getActualStartTime()
  {
    return $this->actualStartTime;
  }
  
  public function setEstimatedEndTime($estimatedEndTime)
  {
    $this->estimatedEndTime = $estimatedEndTime;
  }
  
  public function getEstimatedEndTime()
  {
    return $this->estimatedEndTime;
  }
  
  public function setEstimatedStartTime($estimatedStartTime)
  {
    $this->estimatedStartTime = $estimatedStartTime;
  }
  
  public function getEstimatedStartTime()
  {
    return $this->estimatedStartTime;
  }
}


class_alias(StageSchedule::class, 'Google_Service_CloudAlloyDBAdmin_StageSchedule');
