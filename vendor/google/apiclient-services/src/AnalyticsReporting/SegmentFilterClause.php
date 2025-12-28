<?php


namespace Google\Service\AnalyticsReporting;

class SegmentFilterClause extends \Google\Model
{
  protected $dimensionFilterType = SegmentDimensionFilter::class;
  protected $dimensionFilterDataType = '';
  protected $metricFilterType = SegmentMetricFilter::class;
  protected $metricFilterDataType = '';
  
  public $not;

  
  public function setDimensionFilter(SegmentDimensionFilter $dimensionFilter)
  {
    $this->dimensionFilter = $dimensionFilter;
  }
  
  public function getDimensionFilter()
  {
    return $this->dimensionFilter;
  }
  
  public function setMetricFilter(SegmentMetricFilter $metricFilter)
  {
    $this->metricFilter = $metricFilter;
  }
  
  public function getMetricFilter()
  {
    return $this->metricFilter;
  }
  
  public function setNot($not)
  {
    $this->not = $not;
  }
  
  public function getNot()
  {
    return $this->not;
  }
}


class_alias(SegmentFilterClause::class, 'Google_Service_AnalyticsReporting_SegmentFilterClause');
