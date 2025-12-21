<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonAdScheduleInfo extends \Google\Model
{
  
  public const DAY_OF_WEEK_UNSPECIFIED = 'UNSPECIFIED';
  
  public const DAY_OF_WEEK_UNKNOWN = 'UNKNOWN';
  
  public const DAY_OF_WEEK_MONDAY = 'MONDAY';
  
  public const DAY_OF_WEEK_TUESDAY = 'TUESDAY';
  
  public const DAY_OF_WEEK_WEDNESDAY = 'WEDNESDAY';
  
  public const DAY_OF_WEEK_THURSDAY = 'THURSDAY';
  
  public const DAY_OF_WEEK_FRIDAY = 'FRIDAY';
  
  public const DAY_OF_WEEK_SATURDAY = 'SATURDAY';
  
  public const DAY_OF_WEEK_SUNDAY = 'SUNDAY';
  
  public const END_MINUTE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const END_MINUTE_UNKNOWN = 'UNKNOWN';
  
  public const END_MINUTE_ZERO = 'ZERO';
  
  public const END_MINUTE_FIFTEEN = 'FIFTEEN';
  
  public const END_MINUTE_THIRTY = 'THIRTY';
  
  public const END_MINUTE_FORTY_FIVE = 'FORTY_FIVE';
  
  public const START_MINUTE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const START_MINUTE_UNKNOWN = 'UNKNOWN';
  
  public const START_MINUTE_ZERO = 'ZERO';
  
  public const START_MINUTE_FIFTEEN = 'FIFTEEN';
  
  public const START_MINUTE_THIRTY = 'THIRTY';
  
  public const START_MINUTE_FORTY_FIVE = 'FORTY_FIVE';
  
  public $dayOfWeek;
  
  public $endHour;
  
  public $endMinute;
  
  public $startHour;
  
  public $startMinute;

  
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
  
  public function setEndMinute($endMinute)
  {
    $this->endMinute = $endMinute;
  }
  
  public function getEndMinute()
  {
    return $this->endMinute;
  }
  
  public function setStartHour($startHour)
  {
    $this->startHour = $startHour;
  }
  
  public function getStartHour()
  {
    return $this->startHour;
  }
  
  public function setStartMinute($startMinute)
  {
    $this->startMinute = $startMinute;
  }
  
  public function getStartMinute()
  {
    return $this->startMinute;
  }
}


class_alias(GoogleAdsSearchads360V0CommonAdScheduleInfo::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonAdScheduleInfo');
