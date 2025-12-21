<?php


namespace Google\Service\CloudRedis;

class FixedFrequencySchedule extends \Google\Model
{
  protected $startTimeType = TimeOfDay::class;
  protected $startTimeDataType = '';

  
  public function setStartTime(TimeOfDay $startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(FixedFrequencySchedule::class, 'Google_Service_CloudRedis_FixedFrequencySchedule');
