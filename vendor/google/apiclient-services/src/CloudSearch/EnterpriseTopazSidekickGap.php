<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickGap extends \Google\Model
{
  
  public $displayRemainingTime;
  
  public $endTime;
  
  public $endTimeMs;
  
  public $remainingTime;
  
  public $startTime;
  
  public $startTimeMs;

  
  public function setDisplayRemainingTime($displayRemainingTime)
  {
    $this->displayRemainingTime = $displayRemainingTime;
  }
  
  public function getDisplayRemainingTime()
  {
    return $this->displayRemainingTime;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setEndTimeMs($endTimeMs)
  {
    $this->endTimeMs = $endTimeMs;
  }
  
  public function getEndTimeMs()
  {
    return $this->endTimeMs;
  }
  
  public function setRemainingTime($remainingTime)
  {
    $this->remainingTime = $remainingTime;
  }
  
  public function getRemainingTime()
  {
    return $this->remainingTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStartTimeMs($startTimeMs)
  {
    $this->startTimeMs = $startTimeMs;
  }
  
  public function getStartTimeMs()
  {
    return $this->startTimeMs;
  }
}


class_alias(EnterpriseTopazSidekickGap::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickGap');
