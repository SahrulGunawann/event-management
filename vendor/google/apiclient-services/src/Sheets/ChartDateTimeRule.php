<?php


namespace Google\Service\Sheets;

class ChartDateTimeRule extends \Google\Model
{
  
  public const TYPE_CHART_DATE_TIME_RULE_TYPE_UNSPECIFIED = 'CHART_DATE_TIME_RULE_TYPE_UNSPECIFIED';
  
  public const TYPE_SECOND = 'SECOND';
  
  public const TYPE_MINUTE = 'MINUTE';
  
  public const TYPE_HOUR = 'HOUR';
  
  public const TYPE_HOUR_MINUTE = 'HOUR_MINUTE';
  
  public const TYPE_HOUR_MINUTE_AMPM = 'HOUR_MINUTE_AMPM';
  
  public const TYPE_DAY_OF_WEEK = 'DAY_OF_WEEK';
  
  public const TYPE_DAY_OF_YEAR = 'DAY_OF_YEAR';
  
  public const TYPE_DAY_OF_MONTH = 'DAY_OF_MONTH';
  
  public const TYPE_DAY_MONTH = 'DAY_MONTH';
  
  public const TYPE_MONTH = 'MONTH';
  
  public const TYPE_QUARTER = 'QUARTER';
  
  public const TYPE_YEAR = 'YEAR';
  
  public const TYPE_YEAR_MONTH = 'YEAR_MONTH';
  
  public const TYPE_YEAR_QUARTER = 'YEAR_QUARTER';
  
  public const TYPE_YEAR_MONTH_DAY = 'YEAR_MONTH_DAY';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(ChartDateTimeRule::class, 'Google_Service_Sheets_ChartDateTimeRule');
