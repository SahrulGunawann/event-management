<?php


namespace Google\Service\Dfareporting;

class DateRange extends \Google\Model
{
  public const RELATIVE_DATE_RANGE_TODAY = 'TODAY';
  public const RELATIVE_DATE_RANGE_YESTERDAY = 'YESTERDAY';
  public const RELATIVE_DATE_RANGE_WEEK_TO_DATE = 'WEEK_TO_DATE';
  public const RELATIVE_DATE_RANGE_MONTH_TO_DATE = 'MONTH_TO_DATE';
  public const RELATIVE_DATE_RANGE_QUARTER_TO_DATE = 'QUARTER_TO_DATE';
  public const RELATIVE_DATE_RANGE_YEAR_TO_DATE = 'YEAR_TO_DATE';
  public const RELATIVE_DATE_RANGE_PREVIOUS_WEEK = 'PREVIOUS_WEEK';
  public const RELATIVE_DATE_RANGE_PREVIOUS_MONTH = 'PREVIOUS_MONTH';
  public const RELATIVE_DATE_RANGE_PREVIOUS_QUARTER = 'PREVIOUS_QUARTER';
  public const RELATIVE_DATE_RANGE_PREVIOUS_YEAR = 'PREVIOUS_YEAR';
  public const RELATIVE_DATE_RANGE_LAST_7_DAYS = 'LAST_7_DAYS';
  public const RELATIVE_DATE_RANGE_LAST_30_DAYS = 'LAST_30_DAYS';
  public const RELATIVE_DATE_RANGE_LAST_90_DAYS = 'LAST_90_DAYS';
  public const RELATIVE_DATE_RANGE_LAST_365_DAYS = 'LAST_365_DAYS';
  public const RELATIVE_DATE_RANGE_LAST_24_MONTHS = 'LAST_24_MONTHS';
  public const RELATIVE_DATE_RANGE_LAST_14_DAYS = 'LAST_14_DAYS';
  public const RELATIVE_DATE_RANGE_LAST_60_DAYS = 'LAST_60_DAYS';
  
  public $endDate;
  
  public $kind;
  
  public $relativeDateRange;
  
  public $startDate;

  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setRelativeDateRange($relativeDateRange)
  {
    $this->relativeDateRange = $relativeDateRange;
  }
  
  public function getRelativeDateRange()
  {
    return $this->relativeDateRange;
  }
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
}


class_alias(DateRange::class, 'Google_Service_Dfareporting_DateRange');
