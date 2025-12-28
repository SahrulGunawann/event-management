<?php


namespace Google\Service\DisplayVideo;

class TargetFrequency extends \Google\Model
{
  
  public const TIME_UNIT_TIME_UNIT_UNSPECIFIED = 'TIME_UNIT_UNSPECIFIED';
  
  public const TIME_UNIT_TIME_UNIT_LIFETIME = 'TIME_UNIT_LIFETIME';
  
  public const TIME_UNIT_TIME_UNIT_MONTHS = 'TIME_UNIT_MONTHS';
  
  public const TIME_UNIT_TIME_UNIT_WEEKS = 'TIME_UNIT_WEEKS';
  
  public const TIME_UNIT_TIME_UNIT_DAYS = 'TIME_UNIT_DAYS';
  
  public const TIME_UNIT_TIME_UNIT_HOURS = 'TIME_UNIT_HOURS';
  
  public const TIME_UNIT_TIME_UNIT_MINUTES = 'TIME_UNIT_MINUTES';
  
  public $targetCount;
  
  public $timeUnit;
  
  public $timeUnitCount;

  
  public function setTargetCount($targetCount)
  {
    $this->targetCount = $targetCount;
  }
  
  public function getTargetCount()
  {
    return $this->targetCount;
  }
  
  public function setTimeUnit($timeUnit)
  {
    $this->timeUnit = $timeUnit;
  }
  
  public function getTimeUnit()
  {
    return $this->timeUnit;
  }
  
  public function setTimeUnitCount($timeUnitCount)
  {
    $this->timeUnitCount = $timeUnitCount;
  }
  
  public function getTimeUnitCount()
  {
    return $this->timeUnitCount;
  }
}


class_alias(TargetFrequency::class, 'Google_Service_DisplayVideo_TargetFrequency');
