<?php


namespace Google\Service\Monitoring;

class Hourly extends \Google\Model
{
  
  public $minuteOffset;
  
  public $periodicity;

  
  public function setMinuteOffset($minuteOffset)
  {
    $this->minuteOffset = $minuteOffset;
  }
  
  public function getMinuteOffset()
  {
    return $this->minuteOffset;
  }
  
  public function setPeriodicity($periodicity)
  {
    $this->periodicity = $periodicity;
  }
  
  public function getPeriodicity()
  {
    return $this->periodicity;
  }
}


class_alias(Hourly::class, 'Google_Service_Monitoring_Hourly');
