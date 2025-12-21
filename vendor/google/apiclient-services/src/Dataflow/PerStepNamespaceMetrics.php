<?php


namespace Google\Service\Dataflow;

class PerStepNamespaceMetrics extends \Google\Collection
{
  protected $collection_key = 'metricValues';
  protected $metricValuesType = MetricValue::class;
  protected $metricValuesDataType = 'array';
  
  public $metricsNamespace;
  
  public $originalStep;

  
  public function setMetricValues($metricValues)
  {
    $this->metricValues = $metricValues;
  }
  
  public function getMetricValues()
  {
    return $this->metricValues;
  }
  
  public function setMetricsNamespace($metricsNamespace)
  {
    $this->metricsNamespace = $metricsNamespace;
  }
  
  public function getMetricsNamespace()
  {
    return $this->metricsNamespace;
  }
  
  public function setOriginalStep($originalStep)
  {
    $this->originalStep = $originalStep;
  }
  
  public function getOriginalStep()
  {
    return $this->originalStep;
  }
}


class_alias(PerStepNamespaceMetrics::class, 'Google_Service_Dataflow_PerStepNamespaceMetrics');
