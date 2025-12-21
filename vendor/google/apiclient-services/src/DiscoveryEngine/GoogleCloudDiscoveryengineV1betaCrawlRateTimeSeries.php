<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaCrawlRateTimeSeries extends \Google\Model
{
  protected $qpsTimeSeriesType = GoogleMonitoringV3TimeSeries::class;
  protected $qpsTimeSeriesDataType = '';

  
  public function setQpsTimeSeries(GoogleMonitoringV3TimeSeries $qpsTimeSeries)
  {
    $this->qpsTimeSeries = $qpsTimeSeries;
  }
  
  public function getQpsTimeSeries()
  {
    return $this->qpsTimeSeries;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaCrawlRateTimeSeries::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaCrawlRateTimeSeries');
