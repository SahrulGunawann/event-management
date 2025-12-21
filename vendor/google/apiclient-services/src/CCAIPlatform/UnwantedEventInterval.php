<?php


namespace Google\Service\CCAIPlatform;

class UnwantedEventInterval extends \Google\Model
{
  
  public $durationMinutes;
  protected $startTimeType = DateTime::class;
  protected $startTimeDataType = '';

  
  public function setDurationMinutes($durationMinutes)
  {
    $this->durationMinutes = $durationMinutes;
  }
  
  public function getDurationMinutes()
  {
    return $this->durationMinutes;
  }
  
  public function setStartTime(DateTime $startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(UnwantedEventInterval::class, 'Google_Service_CCAIPlatform_UnwantedEventInterval');
