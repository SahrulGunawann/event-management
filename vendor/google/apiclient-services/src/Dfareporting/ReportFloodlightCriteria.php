<?php


namespace Google\Service\Dfareporting;

class ReportFloodlightCriteria extends \Google\Collection
{
  protected $collection_key = 'metricNames';
  protected $customRichMediaEventsType = DimensionValue::class;
  protected $customRichMediaEventsDataType = 'array';
  protected $dateRangeType = DateRange::class;
  protected $dateRangeDataType = '';
  protected $dimensionFiltersType = DimensionValue::class;
  protected $dimensionFiltersDataType = 'array';
  protected $dimensionsType = SortedDimension::class;
  protected $dimensionsDataType = 'array';
  protected $floodlightConfigIdType = DimensionValue::class;
  protected $floodlightConfigIdDataType = '';
  
  public $metricNames;
  protected $reportPropertiesType = ReportFloodlightCriteriaReportProperties::class;
  protected $reportPropertiesDataType = '';

  
  public function setCustomRichMediaEvents($customRichMediaEvents)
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
  
  public function setFloodlightConfigId(DimensionValue $floodlightConfigId)
  {
    $this->floodlightConfigId = $floodlightConfigId;
  }
  
  public function getFloodlightConfigId()
  {
    return $this->floodlightConfigId;
  }
  
  public function setMetricNames($metricNames)
  {
    $this->metricNames = $metricNames;
  }
  
  public function getMetricNames()
  {
    return $this->metricNames;
  }
  
  public function setReportProperties(ReportFloodlightCriteriaReportProperties $reportProperties)
  {
    $this->reportProperties = $reportProperties;
  }
  
  public function getReportProperties()
  {
    return $this->reportProperties;
  }
}


class_alias(ReportFloodlightCriteria::class, 'Google_Service_Dfareporting_ReportFloodlightCriteria');
