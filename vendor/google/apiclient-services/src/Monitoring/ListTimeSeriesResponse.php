<?php


namespace Google\Service\Monitoring;

class ListTimeSeriesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $executionErrorsType = Status::class;
  protected $executionErrorsDataType = 'array';
  
  public $nextPageToken;
  protected $timeSeriesType = TimeSeries::class;
  protected $timeSeriesDataType = 'array';
  
  public $unit;
  
  public $unreachable;

  
  public function setExecutionErrors($executionErrors)
  {
    $this->executionErrors = $executionErrors;
  }
  
  public function getExecutionErrors()
  {
    return $this->executionErrors;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTimeSeries($timeSeries)
  {
    $this->timeSeries = $timeSeries;
  }
  
  public function getTimeSeries()
  {
    return $this->timeSeries;
  }
  
  public function setUnit($unit)
  {
    $this->unit = $unit;
  }
  
  public function getUnit()
  {
    return $this->unit;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListTimeSeriesResponse::class, 'Google_Service_Monitoring_ListTimeSeriesResponse');
