<?php


namespace Google\Service\AnalyticsData;

class Metadata extends \Google\Collection
{
  protected $collection_key = 'metrics';
  protected $comparisonsType = ComparisonMetadata::class;
  protected $comparisonsDataType = 'array';
  protected $dimensionsType = DimensionMetadata::class;
  protected $dimensionsDataType = 'array';
  protected $metricsType = MetricMetadata::class;
  protected $metricsDataType = 'array';
  
  public $name;

  
  public function setComparisons($comparisons)
  {
    $this->comparisons = $comparisons;
  }
  
  public function getComparisons()
  {
    return $this->comparisons;
  }
  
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


class_alias(Metadata::class, 'Google_Service_AnalyticsData_Metadata');
