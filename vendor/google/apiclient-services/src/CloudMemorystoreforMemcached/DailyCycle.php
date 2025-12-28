<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class DailyCycle extends \Google\Model
{
  
  public $duration;
  protected $startTimeType = TimeOfDay::class;
  protected $startTimeDataType = '';

  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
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


class_alias(DailyCycle::class, 'Google_Service_CloudMemorystoreforMemcached_DailyCycle');
