<?php


namespace Google\Service\AnalyticsReporting;

class ReportRequest extends \Google\Collection
{
  protected $collection_key = 'segments';
  protected $cohortGroupType = CohortGroup::class;
  protected $cohortGroupDataType = '';
  protected $dateRangesType = DateRange::class;
  protected $dateRangesDataType = 'array';
  protected $dimensionFilterClausesType = DimensionFilterClause::class;
  protected $dimensionFilterClausesDataType = 'array';
  protected $dimensionsType = Dimension::class;
  protected $dimensionsDataType = 'array';
  
  public $filtersExpression;
  
  public $hideTotals;
  
  public $hideValueRanges;
  
  public $includeEmptyRows;
  protected $metricFilterClausesType = MetricFilterClause::class;
  protected $metricFilterClausesDataType = 'array';
  protected $metricsType = Metric::class;
  protected $metricsDataType = 'array';
  protected $orderBysType = OrderBy::class;
  protected $orderBysDataType = 'array';
  
  public $pageSize;
  
  public $pageToken;
  protected $pivotsType = Pivot::class;
  protected $pivotsDataType = 'array';
  
  public $samplingLevel;
  protected $segmentsType = Segment::class;
  protected $segmentsDataType = 'array';
  
  public $viewId;

  
  public function setCohortGroup(CohortGroup $cohortGroup)
  {
    $this->cohortGroup = $cohortGroup;
  }
  
  public function getCohortGroup()
  {
    return $this->cohortGroup;
  }
  
  public function setDateRanges($dateRanges)
  {
    $this->dateRanges = $dateRanges;
  }
  
  public function getDateRanges()
  {
    return $this->dateRanges;
  }
  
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
  
  public function setFiltersExpression($filtersExpression)
  {
    $this->filtersExpression = $filtersExpression;
  }
  
  public function getFiltersExpression()
  {
    return $this->filtersExpression;
  }
  
  public function setHideTotals($hideTotals)
  {
    $this->hideTotals = $hideTotals;
  }
  
  public function getHideTotals()
  {
    return $this->hideTotals;
  }
  
  public function setHideValueRanges($hideValueRanges)
  {
    $this->hideValueRanges = $hideValueRanges;
  }
  
  public function getHideValueRanges()
  {
    return $this->hideValueRanges;
  }
  
  public function setIncludeEmptyRows($includeEmptyRows)
  {
    $this->includeEmptyRows = $includeEmptyRows;
  }
  
  public function getIncludeEmptyRows()
  {
    return $this->includeEmptyRows;
  }
  
  public function setMetricFilterClauses($metricFilterClauses)
  {
    $this->metricFilterClauses = $metricFilterClauses;
  }
  
  public function getMetricFilterClauses()
  {
    return $this->metricFilterClauses;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setOrderBys($orderBys)
  {
    $this->orderBys = $orderBys;
  }
  
  public function getOrderBys()
  {
    return $this->orderBys;
  }
  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
  
  public function setPivots($pivots)
  {
    $this->pivots = $pivots;
  }
  
  public function getPivots()
  {
    return $this->pivots;
  }
  
  public function setSamplingLevel($samplingLevel)
  {
    $this->samplingLevel = $samplingLevel;
  }
  
  public function getSamplingLevel()
  {
    return $this->samplingLevel;
  }
  
  public function setSegments($segments)
  {
    $this->segments = $segments;
  }
  
  public function getSegments()
  {
    return $this->segments;
  }
  
  public function setViewId($viewId)
  {
    $this->viewId = $viewId;
  }
  
  public function getViewId()
  {
    return $this->viewId;
  }
}


class_alias(ReportRequest::class, 'Google_Service_AnalyticsReporting_ReportRequest');
