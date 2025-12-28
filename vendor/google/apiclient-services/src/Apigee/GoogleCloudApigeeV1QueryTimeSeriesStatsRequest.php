<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1QueryTimeSeriesStatsRequest extends \Google\Collection
{
  
  public const TIMESTAMP_ORDER_ORDER_UNSPECIFIED = 'ORDER_UNSPECIFIED';
  
  public const TIMESTAMP_ORDER_ASCENDING = 'ASCENDING';
  
  public const TIMESTAMP_ORDER_DESCENDING = 'DESCENDING';
  
  public const WINDOW_SIZE_WINDOW_SIZE_UNSPECIFIED = 'WINDOW_SIZE_UNSPECIFIED';
  
  public const WINDOW_SIZE_MINUTE = 'MINUTE';
  
  public const WINDOW_SIZE_HOUR = 'HOUR';
  
  public const WINDOW_SIZE_DAY = 'DAY';
  
  public const WINDOW_SIZE_MONTH = 'MONTH';
  protected $collection_key = 'metrics';
  
  public $dimensions;
  
  public $filter;
  protected $metricsType = GoogleCloudApigeeV1MetricAggregation::class;
  protected $metricsDataType = 'array';
  
  public $pageSize;
  
  public $pageToken;
  protected $timeRangeType = GoogleTypeInterval::class;
  protected $timeRangeDataType = '';
  
  public $timestampOrder;
  
  public $windowSize;

  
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
  
  public function setTimestampOrder($timestampOrder)
  {
    $this->timestampOrder = $timestampOrder;
  }
  
  public function getTimestampOrder()
  {
    return $this->timestampOrder;
  }
  
  public function setWindowSize($windowSize)
  {
    $this->windowSize = $windowSize;
  }
  
  public function getWindowSize()
  {
    return $this->windowSize;
  }
}


class_alias(GoogleCloudApigeeV1QueryTimeSeriesStatsRequest::class, 'Google_Service_Apigee_GoogleCloudApigeeV1QueryTimeSeriesStatsRequest');
