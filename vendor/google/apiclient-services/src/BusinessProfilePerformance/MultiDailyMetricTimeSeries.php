<?php


namespace Google\Service\BusinessProfilePerformance;

class MultiDailyMetricTimeSeries extends \Google\Collection
{
  protected $collection_key = 'dailyMetricTimeSeries';
  protected $dailyMetricTimeSeriesType = DailyMetricTimeSeries::class;
  protected $dailyMetricTimeSeriesDataType = 'array';

  
  public function setDailyMetricTimeSeries($dailyMetricTimeSeries)
  {
    $this->dailyMetricTimeSeries = $dailyMetricTimeSeries;
  }
  
  public function getDailyMetricTimeSeries()
  {
    return $this->dailyMetricTimeSeries;
  }
}


class_alias(MultiDailyMetricTimeSeries::class, 'Google_Service_BusinessProfilePerformance_MultiDailyMetricTimeSeries');
