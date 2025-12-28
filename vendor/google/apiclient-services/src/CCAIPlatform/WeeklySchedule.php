<?php


namespace Google\Service\CCAIPlatform;

class WeeklySchedule extends \Google\Collection
{
  protected $collection_key = 'days';
  
  public $days;
  
  public $duration;
  protected $endTimeType = TimeOfDay::class;
  protected $endTimeDataType = '';
  protected $startTimeType = TimeOfDay::class;
  protected $startTimeDataType = '';

  
  public function setDays($days)
  {
    $this->days = $days;
  }
  
  public function getDays()
  {
    return $this->days;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setEndTime(TimeOfDay $endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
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


class_alias(WeeklySchedule::class, 'Google_Service_CCAIPlatform_WeeklySchedule');
