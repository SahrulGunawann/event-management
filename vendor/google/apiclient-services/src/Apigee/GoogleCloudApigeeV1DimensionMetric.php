<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DimensionMetric extends \Google\Collection
{
  protected $collection_key = 'metrics';
  
  public $individualNames;
  protected $metricsType = GoogleCloudApigeeV1Metric::class;
  protected $metricsDataType = 'array';
  
  public $name;

  
  public function setIndividualNames($individualNames)
  {
    $this->individualNames = $individualNames;
  }
  
  public function getIndividualNames()
  {
    return $this->individualNames;
  }
  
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


class_alias(GoogleCloudApigeeV1DimensionMetric::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DimensionMetric');
