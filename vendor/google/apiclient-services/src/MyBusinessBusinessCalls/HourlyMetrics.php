<?php


namespace Google\Service\MyBusinessBusinessCalls;

class HourlyMetrics extends \Google\Model
{
  
  public $hour;
  
  public $missedCallsCount;

  
  public function setHour($hour)
  {
    $this->hour = $hour;
  }
  
  public function getHour()
  {
    return $this->hour;
  }
  
  public function setMissedCallsCount($missedCallsCount)
  {
    $this->missedCallsCount = $missedCallsCount;
  }
  
  public function getMissedCallsCount()
  {
    return $this->missedCallsCount;
  }
}


class_alias(HourlyMetrics::class, 'Google_Service_MyBusinessBusinessCalls_HourlyMetrics');
