<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1QueryTabularStatsRequest extends \Google\Collection
{
  protected $collection_key = 'metrics';
  
  public $dimensions;
  
  public $filter;
  protected $metricsType = GoogleCloudApigeeV1MetricAggregation::class;
  protected $metricsDataType = 'array';
  
  public $pageSize;
  
  public $pageToken;
  protected $timeRangeType = GoogleTypeInterval::class;
  protected $timeRangeDataType = '';

  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
  
  public function setTimeRange(GoogleTypeInterval $timeRange)
  {
    $this->timeRange = $timeRange;
  }
  
  public function getTimeRange()
  {
    return $this->timeRange;
  }
}


class_alias(GoogleCloudApigeeV1QueryTabularStatsRequest::class, 'Google_Service_Apigee_GoogleCloudApigeeV1QueryTabularStatsRequest');
