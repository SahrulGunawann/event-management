<?php


namespace Google\Service\CloudRedis;

class ClusterWeeklyMaintenanceWindow extends \Google\Model
{
  
  public const DAY_DAY_OF_WEEK_UNSPECIFIED = 'DAY_OF_WEEK_UNSPECIFIED';
  
  public const DAY_MONDAY = 'MONDAY';
  
  public const DAY_TUESDAY = 'TUESDAY';
  
  public const DAY_WEDNESDAY = 'WEDNESDAY';
  
  public const DAY_THURSDAY = 'THURSDAY';
  
  public const DAY_FRIDAY = 'FRIDAY';
  
  public const DAY_SATURDAY = 'SATURDAY';
  
  public const DAY_SUNDAY = 'SUNDAY';
  
  public $day;
  protected $startTimeType = TimeOfDay::class;
  protected $startTimeDataType = '';

  
  public function setDay($day)
  {
    $this->day = $day;
  }
  
  public function getDay()
  {
    return $this->day;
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


class_alias(ClusterWeeklyMaintenanceWindow::class, 'Google_Service_CloudRedis_ClusterWeeklyMaintenanceWindow');
