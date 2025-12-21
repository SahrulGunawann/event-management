<?php


namespace Google\Service\DisplayVideo;

class DayAndTimeAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const DAY_OF_WEEK_DAY_OF_WEEK_UNSPECIFIED = 'DAY_OF_WEEK_UNSPECIFIED';
  
  public const DAY_OF_WEEK_MONDAY = 'MONDAY';
  
  public const DAY_OF_WEEK_TUESDAY = 'TUESDAY';
  
  public const DAY_OF_WEEK_WEDNESDAY = 'WEDNESDAY';
  
  public const DAY_OF_WEEK_THURSDAY = 'THURSDAY';
  
  public const DAY_OF_WEEK_FRIDAY = 'FRIDAY';
  
  public const DAY_OF_WEEK_SATURDAY = 'SATURDAY';
  
  public const DAY_OF_WEEK_SUNDAY = 'SUNDAY';
  
  public const TIME_ZONE_RESOLUTION_TIME_ZONE_RESOLUTION_UNSPECIFIED = 'TIME_ZONE_RESOLUTION_UNSPECIFIED';
  
  public const TIME_ZONE_RESOLUTION_TIME_ZONE_RESOLUTION_END_USER = 'TIME_ZONE_RESOLUTION_END_USER';
  
  public const TIME_ZONE_RESOLUTION_TIME_ZONE_RESOLUTION_ADVERTISER = 'TIME_ZONE_RESOLUTION_ADVERTISER';
  
  public $dayOfWeek;
  
  public $endHour;
  
  public $startHour;
  
  public $timeZoneResolution;

  
  public function setDayOfWeek($dayOfWeek)
  {
    $this->dayOfWeek = $dayOfWeek;
  }
  
  public function getDayOfWeek()
  {
    return $this->dayOfWeek;
  }
  
  public function setEndHour($endHour)
  {
    $this->endHour = $endHour;
  }
  
  public function getEndHour()
  {
    return $this->endHour;
  }
  
  public function setStartHour($startHour)
  {
    $this->startHour = $startHour;
  }
  
  public function getStartHour()
  {
    return $this->startHour;
  }
  
  public function setTimeZoneResolution($timeZoneResolution)
  {
    $this->timeZoneResolution = $timeZoneResolution;
  }
  
  public function getTimeZoneResolution()
  {
    return $this->timeZoneResolution;
  }
}


class_alias(DayAndTimeAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_DayAndTimeAssignedTargetingOptionDetails');
