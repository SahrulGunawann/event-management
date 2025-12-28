<?php


namespace Google\Service\OracleDatabase;

class ScheduledOperationDetails extends \Google\Model
{
  
  public const DAY_OF_WEEK_DAY_OF_WEEK_UNSPECIFIED = 'DAY_OF_WEEK_UNSPECIFIED';
  
  public const DAY_OF_WEEK_MONDAY = 'MONDAY';
  
  public const DAY_OF_WEEK_TUESDAY = 'TUESDAY';
  
  public const DAY_OF_WEEK_WEDNESDAY = 'WEDNESDAY';
  
  public const DAY_OF_WEEK_THURSDAY = 'THURSDAY';
  
  public const DAY_OF_WEEK_FRIDAY = 'FRIDAY';
  
  public const DAY_OF_WEEK_SATURDAY = 'SATURDAY';
  
  public const DAY_OF_WEEK_SUNDAY = 'SUNDAY';
  
  public $dayOfWeek;
  protected $startTimeType = TimeOfDay::class;
  protected $startTimeDataType = '';
  protected $stopTimeType = TimeOfDay::class;
  protected $stopTimeDataType = '';

  
  public function setDayOfWeek($dayOfWeek)
  {
    $this->dayOfWeek = $dayOfWeek;
  }
  
  public function getDayOfWeek()
  {
    return $this->dayOfWeek;
  }
  
  public function setStartTime(TimeOfDay $startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStopTime(TimeOfDay $stopTime)
  {
    $this->stopTime = $stopTime;
  }
  
  public function getStopTime()
  {
    return $this->stopTime;
  }
}


class_alias(ScheduledOperationDetails::class, 'Google_Service_OracleDatabase_ScheduledOperationDetails');
