<?php


namespace Google\Service\Dataflow;

class PerWorkerMetrics extends \Google\Collection
{
  protected $collection_key = 'perStepNamespaceMetrics';
  protected $perStepNamespaceMetricsType = PerStepNamespaceMetrics::class;
  protected $perStepNamespaceMetricsDataType = 'array';

  
  public function setPerStepNamespaceMetrics($perStepNamespaceMetrics)
  {
    $this->perStepNamespaceMetrics = $perStepNamespaceMetrics;
  }
  
  public function getPerStepNamespaceMetrics()
  {
    return $this->perStepNamespaceMetrics;
  }
}


class_alias(PerWorkerMetrics::class, 'Google_Service_Dataflow_PerWorkerMetrics');
