<?php


namespace Google\Service\Dfareporting;

class ReportCrossDimensionReachCriteria extends \Google\Collection
{
  protected $collection_key = 'overlapMetricNames';
  protected $breakdownType = SortedDimension::class;
  protected $breakdownDataType = 'array';
  protected $dateRangeType = DateRange::class;
  protected $dateRangeDataType = '';
  
  public $dimension;
  protected $dimensionFiltersType = DimensionValue::class;
  protected $dimensionFiltersDataType = 'array';
  
  public $metricNames;
  
  public $overlapMetricNames;
  
  public $pivoted;

  
  public function setBreakdown($breakdown)
  {
    $this->breakdown = $breakdown;
  }
  
  public function getBreakdown()
  {
    return $this->breakdown;
  }
  
  public function setDateRange(DateRange $dateRange)
  {
    $this->dateRange = $dateRange;
  }
  
  public function getDateRange()
  {
    return $this->dateRange;
  }
  
  public function setDimension($dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  
  public function setDimensionFilters($dimensionFilters)
  {
    $this->dimensionFilters = $dimensionFilters;
  }
  
  public function getDimensionFilters()
  {
    return $this->dimensionFilters;
  }
  
  public function setMetricNames($metricNames)
  {
    $this->metricNames = $metricNames;
  }
  
  public function getMetricNames()
  {
    return $this->metricNames;
  }
  
  public function setOverlapMetricNames($overlapMetricNames)
  {
    $this->overlapMetricNames = $overlapMetricNames;
  }
  
  public function getOverlapMetricNames()
  {
    return $this->overlapMetricNames;
  }
  
  public function setPivoted($pivoted)
  {
    $this->pivoted = $pivoted;
  }
  
  public function getPivoted()
  {
    return $this->pivoted;
  }
}


class_alias(ReportCrossDimensionReachCriteria::class, 'Google_Service_Dfareporting_ReportCrossDimensionReachCriteria');
