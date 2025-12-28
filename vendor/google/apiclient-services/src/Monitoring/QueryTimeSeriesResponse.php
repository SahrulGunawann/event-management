<?php


namespace Google\Service\Monitoring;

class QueryTimeSeriesResponse extends \Google\Collection
{
  protected $collection_key = 'timeSeriesData';
  
  public $nextPageToken;
  protected $partialErrorsType = Status::class;
  protected $partialErrorsDataType = 'array';
  protected $timeSeriesDataType = TimeSeriesData::class;
  protected $timeSeriesDataDataType = 'array';
  protected $timeSeriesDescriptorType = TimeSeriesDescriptor::class;
  protected $timeSeriesDescriptorDataType = '';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPartialErrors($partialErrors)
  {
    $this->partialErrors = $partialErrors;
  }
  
  public function getPartialErrors()
  {
    return $this->partialErrors;
  }
  
  public function setTimeSeriesData($timeSeriesData)
  {
    $this->timeSeriesData = $timeSeriesData;
  }
  
  public function getTimeSeriesData()
  {
    return $this->timeSeriesData;
  }
  
  public function setTimeSeriesDescriptor(TimeSeriesDescriptor $timeSeriesDescriptor)
  {
    $this->timeSeriesDescriptor = $timeSeriesDescriptor;
  }
  
  public function getTimeSeriesDescriptor()
  {
    return $this->timeSeriesDescriptor;
  }
}


class_alias(QueryTimeSeriesResponse::class, 'Google_Service_Monitoring_QueryTimeSeriesResponse');
