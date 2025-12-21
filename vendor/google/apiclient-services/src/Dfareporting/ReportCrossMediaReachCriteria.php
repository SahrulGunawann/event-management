<?php


namespace Google\Service\Dfareporting;

class ReportCrossMediaReachCriteria extends \Google\Collection
{
  protected $collection_key = 'metricNames';
  protected $dateRangeType = DateRange::class;
  protected $dateRangeDataType = '';
  protected $dimensionFiltersType = DimensionValue::class;
  protected $dimensionFiltersDataType = 'array';
  protected $dimensionsType = SortedDimension::class;
  protected $dimensionsDataType = 'array';
  
  public $metricNames;

  
  public function setDateRange(DateRange $dateRange)
  {
    $this->dateRange = $dateRange;
  }
  
  public function getDateRange()
  {
    return $this->dateRange;
  }
  
  public function setDimensionFilters($dimensionFilters)
  {
    $this->dimensionFilters = $dimensionFilters;
  }
  
  public function getDimensionFilters()
  {
    return $this->dimensionFilters;
  }
  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setMetricNames($metricNames)
  {
    $this->metricNames = $metricNames;
  }
  
  public function getMetricNames()
  {
    return $this->metricNames;
  }
}


class_alias(ReportCrossMediaReachCriteria::class, 'Google_Service_Dfareporting_ReportCrossMediaReachCriteria');
