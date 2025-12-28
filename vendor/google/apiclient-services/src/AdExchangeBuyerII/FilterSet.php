<?php


namespace Google\Service\AdExchangeBuyerII;

class FilterSet extends \Google\Collection
{
  
  public const ENVIRONMENT_ENVIRONMENT_UNSPECIFIED = 'ENVIRONMENT_UNSPECIFIED';
  
  public const ENVIRONMENT_WEB = 'WEB';
  
  public const ENVIRONMENT_APP = 'APP';
  
  public const FORMAT_FORMAT_UNSPECIFIED = 'FORMAT_UNSPECIFIED';
  
  public const FORMAT_NATIVE_DISPLAY = 'NATIVE_DISPLAY';
  
  public const FORMAT_NATIVE_VIDEO = 'NATIVE_VIDEO';
  
  public const FORMAT_NON_NATIVE_DISPLAY = 'NON_NATIVE_DISPLAY';
  
  public const FORMAT_NON_NATIVE_VIDEO = 'NON_NATIVE_VIDEO';
  
  public const TIME_SERIES_GRANULARITY_TIME_SERIES_GRANULARITY_UNSPECIFIED = 'TIME_SERIES_GRANULARITY_UNSPECIFIED';
  
  public const TIME_SERIES_GRANULARITY_HOURLY = 'HOURLY';
  
  public const TIME_SERIES_GRANULARITY_DAILY = 'DAILY';
  protected $collection_key = 'sellerNetworkIds';
  protected $absoluteDateRangeType = AbsoluteDateRange::class;
  protected $absoluteDateRangeDataType = '';
  
  public $breakdownDimensions;
  
  public $creativeId;
  
  public $dealId;
  
  public $environment;
  
  public $format;
  
  public $formats;
  
  public $name;
  
  public $platforms;
  
  public $publisherIdentifiers;
  protected $realtimeTimeRangeType = RealtimeTimeRange::class;
  protected $realtimeTimeRangeDataType = '';
  protected $relativeDateRangeType = RelativeDateRange::class;
  protected $relativeDateRangeDataType = '';
  
  public $sellerNetworkIds;
  
  public $timeSeriesGranularity;

  
  public function setAbsoluteDateRange(AbsoluteDateRange $absoluteDateRange)
  {
    $this->absoluteDateRange = $absoluteDateRange;
  }
  
  public function getAbsoluteDateRange()
  {
    return $this->absoluteDateRange;
  }
  
  public function setBreakdownDimensions($breakdownDimensions)
  {
    $this->breakdownDimensions = $breakdownDimensions;
  }
  
  public function getBreakdownDimensions()
  {
    return $this->breakdownDimensions;
  }
  
  public function setCreativeId($creativeId)
  {
    $this->creativeId = $creativeId;
  }
  
  public function getCreativeId()
  {
    return $this->creativeId;
  }
  
  public function setDealId($dealId)
  {
    $this->dealId = $dealId;
  }
  
  public function getDealId()
  {
    return $this->dealId;
  }
  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setFormats($formats)
  {
    $this->formats = $formats;
  }
  
  public function getFormats()
  {
    return $this->formats;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPlatforms($platforms)
  {
    $this->platforms = $platforms;
  }
  
  public function getPlatforms()
  {
    return $this->platforms;
  }
  
  public function setPublisherIdentifiers($publisherIdentifiers)
  {
    $this->publisherIdentifiers = $publisherIdentifiers;
  }
  
  public function getPublisherIdentifiers()
  {
    return $this->publisherIdentifiers;
  }
  
  public function setRealtimeTimeRange(RealtimeTimeRange $realtimeTimeRange)
  {
    $this->realtimeTimeRange = $realtimeTimeRange;
  }
  
  public function getRealtimeTimeRange()
  {
    return $this->realtimeTimeRange;
  }
  
  public function setRelativeDateRange(RelativeDateRange $relativeDateRange)
  {
    $this->relativeDateRange = $relativeDateRange;
  }
  
  public function getRelativeDateRange()
  {
    return $this->relativeDateRange;
  }
  
  public function setSellerNetworkIds($sellerNetworkIds)
  {
    $this->sellerNetworkIds = $sellerNetworkIds;
  }
  
  public function getSellerNetworkIds()
  {
    return $this->sellerNetworkIds;
  }
  
  public function setTimeSeriesGranularity($timeSeriesGranularity)
  {
    $this->timeSeriesGranularity = $timeSeriesGranularity;
  }
  
  public function getTimeSeriesGranularity()
  {
    return $this->timeSeriesGranularity;
  }
}


class_alias(FilterSet::class, 'Google_Service_AdExchangeBuyerII_FilterSet');
