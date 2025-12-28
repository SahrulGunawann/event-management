<?php


namespace Google\Service\OSConfig;

class MonthlySchedule extends \Google\Model
{
  
  public $monthDay;
  protected $weekDayOfMonthType = WeekDayOfMonth::class;
  protected $weekDayOfMonthDataType = '';

  
  public function setMonthDay($monthDay)
  {
    $this->monthDay = $monthDay;
  }
  
  public function getMonthDay()
  {
    return $this->monthDay;
  }
  
  public function setWeekDayOfMonth(WeekDayOfMonth $weekDayOfMonth)
  {
    $this->weekDayOfMonth = $weekDayOfMonth;
  }
  
  public function getWeekDayOfMonth()
  {
    return $this->weekDayOfMonth;
  }
}


class_alias(MonthlySchedule::class, 'Google_Service_OSConfig_MonthlySchedule');
