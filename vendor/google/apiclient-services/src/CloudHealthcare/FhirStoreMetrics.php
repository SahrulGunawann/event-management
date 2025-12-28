<?php


namespace Google\Service\CloudHealthcare;

class FhirStoreMetrics extends \Google\Collection
{
  protected $collection_key = 'metrics';
  protected $metricsType = FhirStoreMetric::class;
  protected $metricsDataType = 'array';
  
  public $name;

  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(FhirStoreMetrics::class, 'Google_Service_CloudHealthcare_FhirStoreMetrics');
