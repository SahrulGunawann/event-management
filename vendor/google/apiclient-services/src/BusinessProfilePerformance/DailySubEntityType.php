<?php


namespace Google\Service\BusinessProfilePerformance;

class DailySubEntityType extends \Google\Model
{
  
  public const DAY_OF_WEEK_DAY_OF_WEEK_UNSPECIFIED = 'DAY_OF_WEEK_UNSPECIFIED';
  
  public const DAY_OF_WEEK_MONDAY = 'MONDAY';
  
  public const DAY_OF_WEEK_TUESDAY = 'TUESDAY';
  
  public const DAY_OF_WEEK_WEDNESDAY = 'WEDNESDAY';
  
  public const DAY_OF_WEEK_THURSDAY = 'THURSDAY';
  
  public const DAY_OF_WEEK_FRIDAY = 'FRIDAY';
  
  public const DAY_OF_WEEK_SATURDAY = 'SATURDAY';
  
  public const DAY_OF_WEEK_SUNDAY = 'SUNDAY';
  
  public $dayOfWeek;
  protected $timeOfDayType = TimeOfDay::class;
  protected $timeOfDayDataType = '';

  
  public function setDayOfWeek($dayOfWeek)
  {
    $this->dayOfWeek = $dayOfWeek;
  }
  
  public function getDayOfWeek()
  {
    return $this->dayOfWeek;
  }
  
  public function setTimeOfDay(TimeOfDay $timeOfDay)
  {
    $this->timeOfDay = $timeOfDay;
  }
  
  public function getTimeOfDay()
  {
    return $this->timeOfDay;
  }
}


class_alias(DailySubEntityType::class, 'Google_Service_BusinessProfilePerformance_DailySubEntityType');
