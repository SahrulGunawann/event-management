<?php


namespace Google\Service\VMwareEngine;

class WeeklyTimeInterval extends \Google\Model
{
  
  public const END_DAY_DAY_OF_WEEK_UNSPECIFIED = 'DAY_OF_WEEK_UNSPECIFIED';
  
  public const END_DAY_MONDAY = 'MONDAY';
  
  public const END_DAY_TUESDAY = 'TUESDAY';
  
  public const END_DAY_WEDNESDAY = 'WEDNESDAY';
  
  public const END_DAY_THURSDAY = 'THURSDAY';
  
  public const END_DAY_FRIDAY = 'FRIDAY';
  
  public const END_DAY_SATURDAY = 'SATURDAY';
  
  public const END_DAY_SUNDAY = 'SUNDAY';
  
  public const START_DAY_DAY_OF_WEEK_UNSPECIFIED = 'DAY_OF_WEEK_UNSPECIFIED';
  
  public const START_DAY_MONDAY = 'MONDAY';
  
  public const START_DAY_TUESDAY = 'TUESDAY';
  
  public const START_DAY_WEDNESDAY = 'WEDNESDAY';
  
  public const START_DAY_THURSDAY = 'THURSDAY';
  
  public const START_DAY_FRIDAY = 'FRIDAY';
  
  public const START_DAY_SATURDAY = 'SATURDAY';
  
  public const START_DAY_SUNDAY = 'SUNDAY';
  
  public $endDay;
  protected $endTimeType = TimeOfDay::class;
  protected $endTimeDataType = '';
  
  public $startDay;
  protected $startTimeType = TimeOfDay::class;
  protected $startTimeDataType = '';

  
  public function setEndDay($endDay)
  {
    $this->endDay = $endDay;
  }
  
  public function getEndDay()
  {
    return $this->endDay;
  }
  
  public function setEndTime(TimeOfDay $endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStartDay($startDay)
  {
    $this->startDay = $startDay;
  }
  
  public function getStartDay()
  {
    return $this->startDay;
  }
  
  public function setStartTime(TimeOfDay $startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(WeeklyTimeInterval::class, 'Google_Service_VMwareEngine_WeeklyTimeInterval');
