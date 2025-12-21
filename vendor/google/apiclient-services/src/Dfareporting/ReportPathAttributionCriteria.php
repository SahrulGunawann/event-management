<?php


namespace Google\Service\Dfareporting;

class ReportPathAttributionCriteria extends \Google\Collection
{
  protected $collection_key = 'pathFilters';
  protected $activityFiltersType = DimensionValue::class;
  protected $activityFiltersDataType = 'array';
  protected $customChannelGroupingType = ChannelGrouping::class;
  protected $customChannelGroupingDataType = '';
  protected $dateRangeType = DateRange::class;
  protected $dateRangeDataType = '';
  protected $dimensionsType = SortedDimension::class;
  protected $dimensionsDataType = 'array';
  protected $floodlightConfigIdType = DimensionValue::class;
  protected $floodlightConfigIdDataType = '';
  
  public $metricNames;
  protected $pathFiltersType = PathFilter::class;
  protected $pathFiltersDataType = 'array';

  
  public function setActivityFilters($activityFilters)
  {
    $this->activityFilters = $activityFilters;
  }
  
  public function getActivityFilters()
  {
    return $this->activityFilters;
  }
  
  public function setCustomChannelGrouping(ChannelGrouping $customChannelGrouping)
  {
    $this->customChannelGrouping = $customChannelGrouping;
  }
  
  public function getCustomChannelGrouping()
  {
    return $this->customChannelGrouping;
  }
  
  public function setDateRange(DateRange $dateRange)
  {
    $this->dateRange = $dateRange;
  }
  
  public function getDateRange()
  {
    return $this->dateRange;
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
  
  public function setPathFilters($pathFilters)
  {
    $this->pathFilters = $pathFilters;
  }
  
  public function getPathFilters()
  {
    return $this->pathFilters;
  }
}


class_alias(ReportPathAttributionCriteria::class, 'Google_Service_Dfareporting_ReportPathAttributionCriteria');
