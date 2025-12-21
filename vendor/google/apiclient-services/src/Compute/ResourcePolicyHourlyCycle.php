<?php


namespace Google\Service\Compute;

class ResourcePolicyHourlyCycle extends \Google\Model
{
  
  public $duration;
  
  public $hoursInCycle;
  
  public $startTime;

  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setHoursInCycle($hoursInCycle)
  {
    $this->hoursInCycle = $hoursInCycle;
  }
  
  public function getHoursInCycle()
  {
    return $this->hoursInCycle;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(ResourcePolicyHourlyCycle::class, 'Google_Service_Compute_ResourcePolicyHourlyCycle');
