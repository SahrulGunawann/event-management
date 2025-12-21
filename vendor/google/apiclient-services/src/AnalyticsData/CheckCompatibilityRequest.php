<?php


namespace Google\Service\AnalyticsData;

class CheckCompatibilityRequest extends \Google\Collection
{
  
  public const COMPATIBILITY_FILTER_COMPATIBILITY_UNSPECIFIED = 'COMPATIBILITY_UNSPECIFIED';
  
  public const COMPATIBILITY_FILTER_COMPATIBLE = 'COMPATIBLE';
  
  public const COMPATIBILITY_FILTER_INCOMPATIBLE = 'INCOMPATIBLE';
  protected $collection_key = 'metrics';
  
  public $compatibilityFilter;
  protected $dimensionFilterType = FilterExpression::class;
  protected $dimensionFilterDataType = '';
  protected $dimensionsType = Dimension::class;
  protected $dimensionsDataType = 'array';
  protected $metricFilterType = FilterExpression::class;
  protected $metricFilterDataType = '';
  protected $metricsType = Metric::class;
  protected $metricsDataType = 'array';

  
  public function setCompatibilityFilter($compatibilityFilter)
  {
    $this->compatibilityFilter = $compatibilityFilter;
  }
  
  public function getCompatibilityFilter()
  {
    return $this->compatibilityFilter;
  }
  
  public function setDimensionFilter(FilterExpression $dimensionFilter)
  {
    $this->dimensionFilter = $dimensionFilter;
  }
  
  public function getDimensionFilter()
  {
    return $this->dimensionFilter;
  }
  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setMetricFilter(FilterExpression $metricFilter)
  {
    $this->metricFilter = $metricFilter;
  }
  
  public function getMetricFilter()
  {
    return $this->metricFilter;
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


class_alias(CheckCompatibilityRequest::class, 'Google_Service_AnalyticsData_CheckCompatibilityRequest');
