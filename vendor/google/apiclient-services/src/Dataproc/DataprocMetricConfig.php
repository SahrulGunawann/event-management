<?php


namespace Google\Service\Dataproc;

class DataprocMetricConfig extends \Google\Collection
{
  protected $collection_key = 'metrics';
  protected $metricsType = Metric::class;
  protected $metricsDataType = 'array';

  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
}


class_alias(DataprocMetricConfig::class, 'Google_Service_Dataproc_DataprocMetricConfig');
