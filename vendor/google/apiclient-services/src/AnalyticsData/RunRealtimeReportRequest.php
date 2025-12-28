<?php


namespace Google\Service\AnalyticsData;

class RunRealtimeReportRequest extends \Google\Collection
{
  protected $collection_key = 'orderBys';
  protected $dimensionFilterType = FilterExpression::class;
  protected $dimensionFilterDataType = '';
  protected $dimensionsType = Dimension::class;
  protected $dimensionsDataType = 'array';
  
  public $limit;
  
  public $metricAggregations;
  protected $metricFilterType = FilterExpression::class;
  protected $metricFilterDataType = '';
  protected $metricsType = Metric::class;
  protected $metricsDataType = 'array';
  protected $minuteRangesType = MinuteRange::class;
  protected $minuteRangesDataType = 'array';
  protected $orderBysType = OrderBy::class;
  protected $orderBysDataType = 'array';
  
  public $returnPropertyQuota;

  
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
  
  public function setLimit($limit)
  {
    $this->limit = $limit;
  }
  
  public function getLimit()
  {
    return $this->limit;
  }
  
  public function setMetricAggregations($metricAggregations)
  {
    $this->metricAggregations = $metricAggregations;
  }
  
  public function getMetricAggregations()
  {
    return $this->metricAggregations;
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
  
  public function setMinuteRanges($minuteRanges)
  {
    $this->minuteRanges = $minuteRanges;
  }
  
  public function getMinuteRanges()
  {
    return $this->minuteRanges;
  }
  
  public function setOrderBys($orderBys)
  {
    $this->orderBys = $orderBys;
  }
  
  public function getOrderBys()
  {
    return $this->orderBys;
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


class_alias(RunRealtimeReportRequest::class, 'Google_Service_AnalyticsData_RunRealtimeReportRequest');
