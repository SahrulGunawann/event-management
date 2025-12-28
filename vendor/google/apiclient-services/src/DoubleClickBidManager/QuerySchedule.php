<?php


namespace Google\Service\DoubleClickBidManager;

class QuerySchedule extends \Google\Model
{
  
  public const FREQUENCY_FREQUENCY_UNSPECIFIED = 'FREQUENCY_UNSPECIFIED';
  
  public const FREQUENCY_ONE_TIME = 'ONE_TIME';
  
  public const FREQUENCY_DAILY = 'DAILY';
  
  public const FREQUENCY_WEEKLY = 'WEEKLY';
  
  public const FREQUENCY_SEMI_MONTHLY = 'SEMI_MONTHLY';
  
  public const FREQUENCY_MONTHLY = 'MONTHLY';
  
  public const FREQUENCY_QUARTERLY = 'QUARTERLY';
  
  public const FREQUENCY_YEARLY = 'YEARLY';
  protected $endDateType = Date::class;
  protected $endDateDataType = '';
  
  public $frequency;
  
  public $nextRunTimezoneCode;
  protected $startDateType = Date::class;
  protected $startDateDataType = '';

  
  public function setEndDate(Date $endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setFrequency($frequency)
  {
    $this->frequency = $frequency;
  }
  
  public function getFrequency()
  {
    return $this->frequency;
  }
  
  public function setNextRunTimezoneCode($nextRunTimezoneCode)
  {
    $this->nextRunTimezoneCode = $nextRunTimezoneCode;
  }
  
  public function getNextRunTimezoneCode()
  {
    return $this->nextRunTimezoneCode;
  }
  
  public function setStartDate(Date $startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
}


class_alias(QuerySchedule::class, 'Google_Service_DoubleClickBidManager_QuerySchedule');
