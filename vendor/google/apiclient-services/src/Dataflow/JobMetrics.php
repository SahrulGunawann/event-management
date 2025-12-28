<?php


namespace Google\Service\Dataflow;

class JobMetrics extends \Google\Collection
{
  protected $collection_key = 'metrics';
  
  public $metricTime;
  protected $metricsType = MetricUpdate::class;
  protected $metricsDataType = 'array';

  
  public function setMetricTime($metricTime)
  {
    $this->metricTime = $metricTime;
  }
  
  public function getMetricTime()
  {
    return $this->metricTime;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
}


class_alias(JobMetrics::class, 'Google_Service_Dataflow_JobMetrics');
