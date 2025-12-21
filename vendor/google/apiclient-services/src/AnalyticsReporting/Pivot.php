<?php


namespace Google\Service\AnalyticsReporting;

class Pivot extends \Google\Collection
{
  protected $collection_key = 'metrics';
  protected $dimensionFilterClausesType = DimensionFilterClause::class;
  protected $dimensionFilterClausesDataType = 'array';
  protected $dimensionsType = Dimension::class;
  protected $dimensionsDataType = 'array';
  
  public $maxGroupCount;
  protected $metricsType = Metric::class;
  protected $metricsDataType = 'array';
  
  public $startGroup;

  
  public function setDimensionFilterClauses($dimensionFilterClauses)
  {
    $this->dimensionFilterClauses = $dimensionFilterClauses;
  }
  
  public function getDimensionFilterClauses()
  {
    return $this->dimensionFilterClauses;
  }
  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setMaxGroupCount($maxGroupCount)
  {
    $this->maxGroupCount = $maxGroupCount;
  }
  
  public function getMaxGroupCount()
  {
    return $this->maxGroupCount;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setStartGroup($startGroup)
  {
    $this->startGroup = $startGroup;
  }
  
  public function getStartGroup()
  {
    return $this->startGroup;
  }
}


class_alias(Pivot::class, 'Google_Service_AnalyticsReporting_Pivot');
