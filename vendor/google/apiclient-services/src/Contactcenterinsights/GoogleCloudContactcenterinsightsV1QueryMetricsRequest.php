<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1QueryMetricsRequest extends \Google\Collection
{
  
  public const TIME_GRANULARITY_TIME_GRANULARITY_UNSPECIFIED = 'TIME_GRANULARITY_UNSPECIFIED';
  
  public const TIME_GRANULARITY_NONE = 'NONE';
  
  public const TIME_GRANULARITY_DAILY = 'DAILY';
  
  public const TIME_GRANULARITY_HOURLY = 'HOURLY';
  
  public const TIME_GRANULARITY_PER_MINUTE = 'PER_MINUTE';
  
  public const TIME_GRANULARITY_PER_5_MINUTES = 'PER_5_MINUTES';
  
  public const TIME_GRANULARITY_MONTHLY = 'MONTHLY';
  protected $collection_key = 'dimensions';
  protected $dimensionsType = GoogleCloudContactcenterinsightsV1Dimension::class;
  protected $dimensionsDataType = 'array';
  
  public $filter;
  
  public $measureMask;
  
  public $timeGranularity;

  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setMeasureMask($measureMask)
  {
    $this->measureMask = $measureMask;
  }
  
  public function getMeasureMask()
  {
    return $this->measureMask;
  }
  
  public function setTimeGranularity($timeGranularity)
  {
    $this->timeGranularity = $timeGranularity;
  }
  
  public function getTimeGranularity()
  {
    return $this->timeGranularity;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1QueryMetricsRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1QueryMetricsRequest');
