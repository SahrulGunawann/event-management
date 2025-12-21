<?php


namespace Google\Service\Dataproc;

class ExecutorPeakMetricsDistributions extends \Google\Collection
{
  protected $collection_key = 'quantiles';
  protected $executorMetricsType = ExecutorMetrics::class;
  protected $executorMetricsDataType = 'array';
  public $quantiles;

  
  public function setExecutorMetrics($executorMetrics)
  {
    $this->executorMetrics = $executorMetrics;
  }
  
  public function getExecutorMetrics()
  {
    return $this->executorMetrics;
  }
  public function setQuantiles($quantiles)
  {
    $this->quantiles = $quantiles;
  }
  public function getQuantiles()
  {
    return $this->quantiles;
  }
}


class_alias(ExecutorPeakMetricsDistributions::class, 'Google_Service_Dataproc_ExecutorPeakMetricsDistributions');
