<?php


namespace Google\Service\AnalyticsData;

class RunPivotReportRequest extends \Google\Collection
{
  protected $collection_key = 'pivots';
  protected $cohortSpecType = CohortSpec::class;
  protected $cohortSpecDataType = '';
  protected $comparisonsType = Comparison::class;
  protected $comparisonsDataType = 'array';
  
  public $currencyCode;
  protected $dateRangesType = DateRange::class;
  protected $dateRangesDataType = 'array';
  protected $dimensionFilterType = FilterExpression::class;
  protected $dimensionFilterDataType = '';
  protected $dimensionsType = Dimension::class;
  protected $dimensionsDataType = 'array';
  
  public $keepEmptyRows;
  protected $metricFilterType = FilterExpression::class;
  protected $metricFilterDataType = '';
  protected $metricsType = Metric::class;
  protected $metricsDataType = 'array';
  protected $pivotsType = Pivot::class;
  protected $pivotsDataType = 'array';
  
  public $property;
  
  public $returnPropertyQuota;

  
  public function setCohortSpec(CohortSpec $cohortSpec)
  {
    $this->cohortSpec = $cohortSpec;
  }
  
  public function getCohortSpec()
  {
    return $this->cohortSpec;
  }
  
  public function setComparisons($comparisons)
  {
    $this->comparisons = $comparisons;
  }
  
  public function getComparisons()
  {
    return $this->comparisons;
  }
  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setDateRanges($dateRanges)
  {
    $this->dateRanges = $dateRanges;
  }
  
  public function getDateRanges()
  {
    return $this->dateRanges;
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
  
  public function setKeepEmptyRows($keepEmptyRows)
  {
    $this->keepEmptyRows = $keepEmptyRows;
  }
  
  public function getKeepEmptyRows()
  {
    return $this->keepEmptyRows;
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
  
  public function setPivots($pivots)
  {
    $this->pivots = $pivots;
  }
  
  public function getPivots()
  {
    return $this->pivots;
  }
  
  public function setProperty($property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
  }
  
  public function setReturnPropertyQuota($returnPropertyQuota)
  {
    $this->returnPropertyQuota = $returnPropertyQuota;
  }
  
  public function getReturnPropertyQuota()
  {
    return $this->returnPropertyQuota;
  }
}


class_alias(RunPivotReportRequest::class, 'Google_Service_AnalyticsData_RunPivotReportRequest');
