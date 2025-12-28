<?php


namespace Google\Service\Monitoring;

class CreateTimeSeriesRequest extends \Google\Collection
{
  protected $collection_key = 'timeSeries';
  protected $timeSeriesType = TimeSeries::class;
  protected $timeSeriesDataType = 'array';

  
  public function setTimeSeries($timeSeries)
  {
    $this->timeSeries = $timeSeries;
  }
  
  public function getTimeSeries()
  {
    return $this->timeSeries;
  }
}


class_alias(CreateTimeSeriesRequest::class, 'Google_Service_Monitoring_CreateTimeSeriesRequest');
