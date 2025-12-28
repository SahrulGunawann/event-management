<?php


namespace Google\Service\Dfareporting;

class CrossDimensionReachReportCompatibleFields extends \Google\Collection
{
  protected $collection_key = 'overlapMetrics';
  protected $breakdownType = Dimension::class;
  protected $breakdownDataType = 'array';
  protected $dimensionFiltersType = Dimension::class;
  protected $dimensionFiltersDataType = 'array';
  
  public $kind;
  protected $metricsType = Metric::class;
  protected $metricsDataType = 'array';
  protected $overlapMetricsType = Metric::class;
  protected $overlapMetricsDataType = 'array';

  
  public function setBreakdown($breakdown)
  {
    $this->breakdown = $breakdown;
  }
  
  public function getBreakdown()
  {
    return $this->breakdown;
  }
  
  public function setDimensionFilters($dimensionFilters)
  {
    $this->dimensionFilters = $dimensionFilters;
  }
  
  public function getDimensionFilters()
  {
    return $this->dimensionFilters;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setOverlapMetrics($overlapMetrics)
  {
    $this->overlapMetrics = $overlapMetrics;
  }
  
  public function getOverlapMetrics()
  {
    return $this->overlapMetrics;
  }
}


class_alias(CrossDimensionReachReportCompatibleFields::class, 'Google_Service_Dfareporting_CrossDimensionReachReportCompatibleFields');
