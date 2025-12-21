<?php


namespace Google\Service\Dfareporting;

class ReportCriteria extends \Google\Collection
{
  protected $collection_key = 'metricNames';
  protected $activitiesType = Activities::class;
  protected $activitiesDataType = '';
  protected $customRichMediaEventsType = CustomRichMediaEvents::class;
  protected $customRichMediaEventsDataType = '';
  protected $dateRangeType = DateRange::class;
  protected $dateRangeDataType = '';
  protected $dimensionFiltersType = DimensionValue::class;
  protected $dimensionFiltersDataType = 'array';
  protected $dimensionsType = SortedDimension::class;
  protected $dimensionsDataType = 'array';
  
  public $metricNames;

  
  public function setActivities(Activities $activities)
  {
    $this->activities = $activities;
  }
  
  public function getActivities()
  {
    return $this->activities;
  }
  
  public function setCustomRichMediaEvents(CustomRichMediaEvents $customRichMediaEvents)
  {
    $this->customRichMediaEvents = $customRichMediaEvents;
  }
  
  public function getCustomRichMediaEvents()
  {
    return $this->customRichMediaEvents;
  }
  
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


class_alias(ReportCriteria::class, 'Google_Service_Dfareporting_ReportCriteria');
