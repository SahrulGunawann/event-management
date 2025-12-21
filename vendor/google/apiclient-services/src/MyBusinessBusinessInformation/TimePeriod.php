<?php


namespace Google\Service\MyBusinessBusinessInformation;

class TimePeriod extends \Google\Model
{
  
  public const CLOSE_DAY_DAY_OF_WEEK_UNSPECIFIED = 'DAY_OF_WEEK_UNSPECIFIED';
  
  public const CLOSE_DAY_MONDAY = 'MONDAY';
  
  public const CLOSE_DAY_TUESDAY = 'TUESDAY';
  
  public const CLOSE_DAY_WEDNESDAY = 'WEDNESDAY';
  
  public const CLOSE_DAY_THURSDAY = 'THURSDAY';
  
  public const CLOSE_DAY_FRIDAY = 'FRIDAY';
  
  public const CLOSE_DAY_SATURDAY = 'SATURDAY';
  
  public const CLOSE_DAY_SUNDAY = 'SUNDAY';
  
  public const OPEN_DAY_DAY_OF_WEEK_UNSPECIFIED = 'DAY_OF_WEEK_UNSPECIFIED';
  
  public const OPEN_DAY_MONDAY = 'MONDAY';
  
  public const OPEN_DAY_TUESDAY = 'TUESDAY';
  
  public const OPEN_DAY_WEDNESDAY = 'WEDNESDAY';
  
  public const OPEN_DAY_THURSDAY = 'THURSDAY';
  
  public const OPEN_DAY_FRIDAY = 'FRIDAY';
  
  public const OPEN_DAY_SATURDAY = 'SATURDAY';
  
  public const OPEN_DAY_SUNDAY = 'SUNDAY';
  
  public $closeDay;
  protected $closeTimeType = TimeOfDay::class;
  protected $closeTimeDataType = '';
  
  public $openDay;
  protected $openTimeType = TimeOfDay::class;
  protected $openTimeDataType = '';

  
  public function setCloseDay($closeDay)
  {
    $this->closeDay = $closeDay;
  }
  
  public function getCloseDay()
  {
    return $this->closeDay;
  }
  
  public function setCloseTime(TimeOfDay $closeTime)
  {
    $this->closeTime = $closeTime;
  }
  
  public function getCloseTime()
  {
    return $this->closeTime;
  }
  
  public function setOpenDay($openDay)
  {
    $this->openDay = $openDay;
  }
  
  public function getOpenDay()
  {
    return $this->openDay;
  }
  
  public function setOpenTime(TimeOfDay $openTime)
  {
    $this->openTime = $openTime;
  }
  
  public function getOpenTime()
  {
    return $this->openTime;
  }
}


class_alias(TimePeriod::class, 'Google_Service_MyBusinessBusinessInformation_TimePeriod');
