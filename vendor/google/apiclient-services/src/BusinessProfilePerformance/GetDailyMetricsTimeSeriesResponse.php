<?php


namespace Google\Service\BusinessProfilePerformance;

class GetDailyMetricsTimeSeriesResponse extends \Google\Model
{
  protected $timeSeriesType = TimeSeries::class;
  protected $timeSeriesDataType = '';

  
  public function setTimeSeries(TimeSeries $timeSeries)
  {
    $this->timeSeries = $timeSeries;
  }
  
  public function getTimeSeries()
  {
    return $this->timeSeries;
  }
}


class_alias(GetDailyMetricsTimeSeriesResponse::class, 'Google_Service_BusinessProfilePerformance_GetDailyMetricsTimeSeriesResponse');
