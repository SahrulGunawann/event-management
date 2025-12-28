<?php


namespace Google\Service\Compute;

class ResourcePolicyWeeklyCycleDayOfWeek extends \Google\Model
{
  public const DAY_FRIDAY = 'FRIDAY';
  public const DAY_INVALID = 'INVALID';
  public const DAY_MONDAY = 'MONDAY';
  public const DAY_SATURDAY = 'SATURDAY';
  public const DAY_SUNDAY = 'SUNDAY';
  public const DAY_THURSDAY = 'THURSDAY';
  public const DAY_TUESDAY = 'TUESDAY';
  public const DAY_WEDNESDAY = 'WEDNESDAY';
  
  public $day;
  
  public $duration;
  
  public $startTime;

  
  public function setDay($day)
  {
    $this->day = $day;
  }
  
  public function getDay()
  {
    return $this->day;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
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


class_alias(ResourcePolicyWeeklyCycleDayOfWeek::class, 'Google_Service_Compute_ResourcePolicyWeeklyCycleDayOfWeek');
