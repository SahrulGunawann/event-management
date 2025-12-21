<?php


namespace Google\Service\BusinessProfilePerformance;

class FetchMultiDailyMetricsTimeSeriesResponse extends \Google\Collection
{
  protected $collection_key = 'multiDailyMetricTimeSeries';
  protected $multiDailyMetricTimeSeriesType = MultiDailyMetricTimeSeries::class;
  protected $multiDailyMetricTimeSeriesDataType = 'array';

  
  public function setMultiDailyMetricTimeSeries($multiDailyMetricTimeSeries)
  {
    $this->multiDailyMetricTimeSeries = $multiDailyMetricTimeSeries;
  }
  
  public function getMultiDailyMetricTimeSeries()
  {
    return $this->multiDailyMetricTimeSeries;
  }
}


class_alias(FetchMultiDailyMetricsTimeSeriesResponse::class, 'Google_Service_BusinessProfilePerformance_FetchMultiDailyMetricsTimeSeriesResponse');
