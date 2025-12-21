<?php


namespace Google\Service\BusinessProfilePerformance;

class DailyMetricTimeSeries extends \Google\Model
{
  
  public const DAILY_METRIC_DAILY_METRIC_UNKNOWN = 'DAILY_METRIC_UNKNOWN';
  
  public const DAILY_METRIC_BUSINESS_IMPRESSIONS_DESKTOP_MAPS = 'BUSINESS_IMPRESSIONS_DESKTOP_MAPS';
  
  public const DAILY_METRIC_BUSINESS_IMPRESSIONS_DESKTOP_SEARCH = 'BUSINESS_IMPRESSIONS_DESKTOP_SEARCH';
  
  public const DAILY_METRIC_BUSINESS_IMPRESSIONS_MOBILE_MAPS = 'BUSINESS_IMPRESSIONS_MOBILE_MAPS';
  
  public const DAILY_METRIC_BUSINESS_IMPRESSIONS_MOBILE_SEARCH = 'BUSINESS_IMPRESSIONS_MOBILE_SEARCH';
  
  public const DAILY_METRIC_BUSINESS_CONVERSATIONS = 'BUSINESS_CONVERSATIONS';
  
  public const DAILY_METRIC_BUSINESS_DIRECTION_REQUESTS = 'BUSINESS_DIRECTION_REQUESTS';
  
  public const DAILY_METRIC_CALL_CLICKS = 'CALL_CLICKS';
  
  public const DAILY_METRIC_WEBSITE_CLICKS = 'WEBSITE_CLICKS';
  
  public const DAILY_METRIC_BUSINESS_BOOKINGS = 'BUSINESS_BOOKINGS';
  
  public const DAILY_METRIC_BUSINESS_FOOD_ORDERS = 'BUSINESS_FOOD_ORDERS';
  
  public const DAILY_METRIC_BUSINESS_FOOD_MENU_CLICKS = 'BUSINESS_FOOD_MENU_CLICKS';
  
  public $dailyMetric;
  protected $dailySubEntityTypeType = DailySubEntityType::class;
  protected $dailySubEntityTypeDataType = '';
  protected $timeSeriesType = TimeSeries::class;
  protected $timeSeriesDataType = '';

  
  public function setDailyMetric($dailyMetric)
  {
    $this->dailyMetric = $dailyMetric;
  }
  
  public function getDailyMetric()
  {
    return $this->dailyMetric;
  }
  
  public function setDailySubEntityType(DailySubEntityType $dailySubEntityType)
  {
    $this->dailySubEntityType = $dailySubEntityType;
  }
  
  public function getDailySubEntityType()
  {
    return $this->dailySubEntityType;
  }
  
  public function setTimeSeries(TimeSeries $timeSeries)
  {
    $this->timeSeries = $timeSeries;
  }
  
  public function getTimeSeries()
  {
    return $this->timeSeries;
  }
}


class_alias(DailyMetricTimeSeries::class, 'Google_Service_BusinessProfilePerformance_DailyMetricTimeSeries');
