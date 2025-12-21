<?php


namespace Google\Service\OSConfig;

class RecurringSchedule extends \Google\Model
{
  
  public $endTime;
  
  public $frequency;
  
  public $lastExecuteTime;
  protected $monthlyType = MonthlySchedule::class;
  protected $monthlyDataType = '';
  
  public $nextExecuteTime;
  
  public $startTime;
  protected $timeOfDayType = TimeOfDay::class;
  protected $timeOfDayDataType = '';
  protected $timeZoneType = TimeZone::class;
  protected $timeZoneDataType = '';
  protected $weeklyType = WeeklySchedule::class;
  protected $weeklyDataType = '';

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setFrequency($frequency)
  {
    $this->frequency = $frequency;
  }
  
  public function getFrequency()
  {
    return $this->frequency;
  }
  
  public function setLastExecuteTime($lastExecuteTime)
  {
    $this->lastExecuteTime = $lastExecuteTime;
  }
  
  public function getLastExecuteTime()
  {
    return $this->lastExecuteTime;
  }
  
  public function setMonthly(MonthlySchedule $monthly)
  {
    $this->monthly = $monthly;
  }
  
  public function getMonthly()
  {
    return $this->monthly;
  }
  
  public function setNextExecuteTime($nextExecuteTime)
  {
    $this->nextExecuteTime = $nextExecuteTime;
  }
  
  public function getNextExecuteTime()
  {
    return $this->nextExecuteTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setTimeOfDay(TimeOfDay $timeOfDay)
  {
    $this->timeOfDay = $timeOfDay;
  }
  
  public function getTimeOfDay()
  {
    return $this->timeOfDay;
  }
  
  public function setTimeZone(TimeZone $timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setWeekly(WeeklySchedule $weekly)
  {
    $this->weekly = $weekly;
  }
  
  public function getWeekly()
  {
    return $this->weekly;
  }
}


class_alias(RecurringSchedule::class, 'Google_Service_OSConfig_RecurringSchedule');
