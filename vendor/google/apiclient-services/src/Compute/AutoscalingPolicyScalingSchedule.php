<?php


namespace Google\Service\Compute;

class AutoscalingPolicyScalingSchedule extends \Google\Model
{
  
  public $description;
  
  public $disabled;
  
  public $durationSec;
  
  public $minRequiredReplicas;
  
  public $schedule;
  
  public $timeZone;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setDurationSec($durationSec)
  {
    $this->durationSec = $durationSec;
  }
  
  public function getDurationSec()
  {
    return $this->durationSec;
  }
  
  public function setMinRequiredReplicas($minRequiredReplicas)
  {
    $this->minRequiredReplicas = $minRequiredReplicas;
  }
  
  public function getMinRequiredReplicas()
  {
    return $this->minRequiredReplicas;
  }
  
  public function setSchedule($schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(AutoscalingPolicyScalingSchedule::class, 'Google_Service_Compute_AutoscalingPolicyScalingSchedule');
