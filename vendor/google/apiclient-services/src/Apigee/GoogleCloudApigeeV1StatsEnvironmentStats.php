<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1StatsEnvironmentStats extends \Google\Collection
{
  protected $collection_key = 'metrics';
  protected $dimensionsType = GoogleCloudApigeeV1DimensionMetric::class;
  protected $dimensionsDataType = 'array';
  protected $metricsType = GoogleCloudApigeeV1Metric::class;
  protected $metricsDataType = 'array';
  
  public $name;

  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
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


class_alias(GoogleCloudApigeeV1StatsEnvironmentStats::class, 'Google_Service_Apigee_GoogleCloudApigeeV1StatsEnvironmentStats');
