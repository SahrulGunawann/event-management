<?php


namespace Google\Service\Backupdr;

class WeekDayOfMonth extends \Google\Model
{
  
  public const DAY_OF_WEEK_DAY_OF_WEEK_UNSPECIFIED = 'DAY_OF_WEEK_UNSPECIFIED';
  
  public const DAY_OF_WEEK_MONDAY = 'MONDAY';
  
  public const DAY_OF_WEEK_TUESDAY = 'TUESDAY';
  
  public const DAY_OF_WEEK_WEDNESDAY = 'WEDNESDAY';
  
  public const DAY_OF_WEEK_THURSDAY = 'THURSDAY';
  
  public const DAY_OF_WEEK_FRIDAY = 'FRIDAY';
  
  public const DAY_OF_WEEK_SATURDAY = 'SATURDAY';
  
  public const DAY_OF_WEEK_SUNDAY = 'SUNDAY';
  
  public const WEEK_OF_MONTH_WEEK_OF_MONTH_UNSPECIFIED = 'WEEK_OF_MONTH_UNSPECIFIED';
  
  public const WEEK_OF_MONTH_FIRST = 'FIRST';
  
  public const WEEK_OF_MONTH_SECOND = 'SECOND';
  
  public const WEEK_OF_MONTH_THIRD = 'THIRD';
  
  public const WEEK_OF_MONTH_FOURTH = 'FOURTH';
  
  public const WEEK_OF_MONTH_LAST = 'LAST';
  
  public $dayOfWeek;
  
  public $weekOfMonth;

  
  public function setDayOfWeek($dayOfWeek)
  {
    $this->dayOfWeek = $dayOfWeek;
  }
  
  public function getDayOfWeek()
  {
    return $this->dayOfWeek;
  }
  
  public function setWeekOfMonth($weekOfMonth)
  {
    $this->weekOfMonth = $weekOfMonth;
  }
  
  public function getWeekOfMonth()
  {
    return $this->weekOfMonth;
  }
}


class_alias(WeekDayOfMonth::class, 'Google_Service_Backupdr_WeekDayOfMonth');
