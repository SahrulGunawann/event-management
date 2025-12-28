<?php


namespace Google\Service\MyBusinessBusinessCalls;

class AggregateMetrics extends \Google\Collection
{
  protected $collection_key = 'weekdayMetrics';
  
  public $answeredCallsCount;
  protected $endDateType = Date::class;
  protected $endDateDataType = '';
  protected $hourlyMetricsType = HourlyMetrics::class;
  protected $hourlyMetricsDataType = 'array';
  
  public $missedCallsCount;
  protected $startDateType = Date::class;
  protected $startDateDataType = '';
  protected $weekdayMetricsType = WeekDayMetrics::class;
  protected $weekdayMetricsDataType = 'array';

  
  public function setAnsweredCallsCount($answeredCallsCount)
  {
    $this->answeredCallsCount = $answeredCallsCount;
  }
  
  public function getAnsweredCallsCount()
  {
    return $this->answeredCallsCount;
  }
  
  public function setEndDate(Date $endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setHourlyMetrics($hourlyMetrics)
  {
    $this->hourlyMetrics = $hourlyMetrics;
  }
  
  public function getHourlyMetrics()
  {
    return $this->hourlyMetrics;
  }
  
  public function setMissedCallsCount($missedCallsCount)
  {
    $this->missedCallsCount = $missedCallsCount;
  }
  
  public function getMissedCallsCount()
  {
    return $this->missedCallsCount;
  }
  
  public function setStartDate(Date $startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setWeekdayMetrics($weekdayMetrics)
  {
    $this->weekdayMetrics = $weekdayMetrics;
  }
  
  public function getWeekdayMetrics()
  {
    return $this->weekdayMetrics;
  }
}


class_alias(AggregateMetrics::class, 'Google_Service_MyBusinessBusinessCalls_AggregateMetrics');
