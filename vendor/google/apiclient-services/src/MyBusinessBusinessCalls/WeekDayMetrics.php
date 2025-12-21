<?php


namespace Google\Service\MyBusinessBusinessCalls;

class WeekDayMetrics extends \Google\Model
{
  
  public $day;
  
  public $missedCallsCount;

  
  public function setDay($day)
  {
    $this->day = $day;
  }
  
  public function getDay()
  {
    return $this->day;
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


class_alias(WeekDayMetrics::class, 'Google_Service_MyBusinessBusinessCalls_WeekDayMetrics');
