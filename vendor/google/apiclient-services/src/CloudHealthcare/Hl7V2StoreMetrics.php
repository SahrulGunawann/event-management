<?php


namespace Google\Service\CloudHealthcare;

class Hl7V2StoreMetrics extends \Google\Collection
{
  protected $collection_key = 'metrics';
  protected $metricsType = Hl7V2StoreMetric::class;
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


class_alias(Hl7V2StoreMetrics::class, 'Google_Service_CloudHealthcare_Hl7V2StoreMetrics');
