<?php


namespace Google\Service\Logging;

class ListLogMetricsResponse extends \Google\Collection
{
  protected $collection_key = 'metrics';
  protected $metricsType = LogMetric::class;
  protected $metricsDataType = 'array';
  
  public $nextPageToken;

  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListLogMetricsResponse::class, 'Google_Service_Logging_ListLogMetricsResponse');
