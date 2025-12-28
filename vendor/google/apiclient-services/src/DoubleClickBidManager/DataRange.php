<?php


namespace Google\Service\DoubleClickBidManager;

class DataRange extends \Google\Model
{
  
  public const RANGE_RANGE_UNSPECIFIED = 'RANGE_UNSPECIFIED';
  
  public const RANGE_CUSTOM_DATES = 'CUSTOM_DATES';
  
  public const RANGE_CURRENT_DAY = 'CURRENT_DAY';
  
  public const RANGE_PREVIOUS_DAY = 'PREVIOUS_DAY';
  
  public const RANGE_WEEK_TO_DATE = 'WEEK_TO_DATE';
  
  public const RANGE_MONTH_TO_DATE = 'MONTH_TO_DATE';
  
  public const RANGE_QUARTER_TO_DATE = 'QUARTER_TO_DATE';
  
  public const RANGE_YEAR_TO_DATE = 'YEAR_TO_DATE';
  
  public const RANGE_PREVIOUS_WEEK = 'PREVIOUS_WEEK';
  
  public const RANGE_PREVIOUS_MONTH = 'PREVIOUS_MONTH';
  
  public const RANGE_PREVIOUS_QUARTER = 'PREVIOUS_QUARTER';
  
  public const RANGE_PREVIOUS_YEAR = 'PREVIOUS_YEAR';
  
  public const RANGE_LAST_7_DAYS = 'LAST_7_DAYS';
  
  public const RANGE_LAST_30_DAYS = 'LAST_30_DAYS';
  
  public const RANGE_LAST_90_DAYS = 'LAST_90_DAYS';
  
  public const RANGE_LAST_365_DAYS = 'LAST_365_DAYS';
  
  public const RANGE_ALL_TIME = 'ALL_TIME';
  
  public const RANGE_LAST_14_DAYS = 'LAST_14_DAYS';
  
  public const RANGE_LAST_60_DAYS = 'LAST_60_DAYS';
  protected $customEndDateType = Date::class;
  protected $customEndDateDataType = '';
  protected $customStartDateType = Date::class;
  protected $customStartDateDataType = '';
  
  public $range;

  
  public function setCustomEndDate(Date $customEndDate)
  {
    $this->customEndDate = $customEndDate;
  }
  
  public function getCustomEndDate()
  {
    return $this->customEndDate;
  }
  
  public function setCustomStartDate(Date $customStartDate)
  {
    $this->customStartDate = $customStartDate;
  }
  
  public function getCustomStartDate()
  {
    return $this->customStartDate;
  }
  
  public function setRange($range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(DataRange::class, 'Google_Service_DoubleClickBidManager_DataRange');
