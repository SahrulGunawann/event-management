<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class DayPart extends \Google\Model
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
  protected $endTimeType = TimeOfDay::class;
  protected $endTimeDataType = '';
  protected $startTimeType = TimeOfDay::class;
  protected $startTimeDataType = '';

  
  public function setDayOfWeek($dayOfWeek)
  {
    $this->dayOfWeek = $dayOfWeek;
  }
  
  public function getDayOfWeek()
  {
    return $this->dayOfWeek;
  }
  
  public function setEndTime(TimeOfDay $endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStartTime(TimeOfDay $startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(DayPart::class, 'Google_Service_AuthorizedBuyersMarketplace_DayPart');
