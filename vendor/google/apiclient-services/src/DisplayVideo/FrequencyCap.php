<?php


namespace Google\Service\DisplayVideo;

class FrequencyCap extends \Google\Model
{
  
  public const TIME_UNIT_TIME_UNIT_UNSPECIFIED = 'TIME_UNIT_UNSPECIFIED';
  
  public const TIME_UNIT_TIME_UNIT_LIFETIME = 'TIME_UNIT_LIFETIME';
  
  public const TIME_UNIT_TIME_UNIT_MONTHS = 'TIME_UNIT_MONTHS';
  
  public const TIME_UNIT_TIME_UNIT_WEEKS = 'TIME_UNIT_WEEKS';
  
  public const TIME_UNIT_TIME_UNIT_DAYS = 'TIME_UNIT_DAYS';
  
  public const TIME_UNIT_TIME_UNIT_HOURS = 'TIME_UNIT_HOURS';
  
  public const TIME_UNIT_TIME_UNIT_MINUTES = 'TIME_UNIT_MINUTES';
  
  public $maxImpressions;
  
  public $maxViews;
  
  public $timeUnit;
  
  public $timeUnitCount;
  
  public $unlimited;

  
  public function setMaxImpressions($maxImpressions)
  {
    $this->maxImpressions = $maxImpressions;
  }
  
  public function getMaxImpressions()
  {
    return $this->maxImpressions;
  }
  
  public function setMaxViews($maxViews)
  {
    $this->maxViews = $maxViews;
  }
  
  public function getMaxViews()
  {
    return $this->maxViews;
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
  
  public function setUnlimited($unlimited)
  {
    $this->unlimited = $unlimited;
  }
  
  public function getUnlimited()
  {
    return $this->unlimited;
  }
}


class_alias(FrequencyCap::class, 'Google_Service_DisplayVideo_FrequencyCap');
