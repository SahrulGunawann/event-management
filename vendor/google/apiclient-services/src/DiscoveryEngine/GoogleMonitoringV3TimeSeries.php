<?php


namespace Google\Service\DiscoveryEngine;

class GoogleMonitoringV3TimeSeries extends \Google\Collection
{
  
  public const METRIC_KIND_METRIC_KIND_UNSPECIFIED = 'METRIC_KIND_UNSPECIFIED';
  
  public const METRIC_KIND_GAUGE = 'GAUGE';
  
  public const METRIC_KIND_DELTA = 'DELTA';
  
  public const METRIC_KIND_CUMULATIVE = 'CUMULATIVE';
  
  public const VALUE_TYPE_VALUE_TYPE_UNSPECIFIED = 'VALUE_TYPE_UNSPECIFIED';
  
  public const VALUE_TYPE_BOOL = 'BOOL';
  
  public const VALUE_TYPE_INT64 = 'INT64';
  
  public const VALUE_TYPE_DOUBLE = 'DOUBLE';
  
  public const VALUE_TYPE_STRING = 'STRING';
  
  public const VALUE_TYPE_DISTRIBUTION = 'DISTRIBUTION';
  
  public const VALUE_TYPE_MONEY = 'MONEY';
  protected $collection_key = 'points';
  
  public $description;
  protected $metadataType = GoogleApiMonitoredResourceMetadata::class;
  protected $metadataDataType = '';
  protected $metricType = GoogleApiMetric::class;
  protected $metricDataType = '';
  
  public $metricKind;
  protected $pointsType = GoogleMonitoringV3Point::class;
  protected $pointsDataType = 'array';
  protected $resourceType = GoogleApiMonitoredResource::class;
  protected $resourceDataType = '';
  
  public $unit;
  
  public $valueType;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setMetadata(GoogleApiMonitoredResourceMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMetric(GoogleApiMetric $metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
  
  public function setMetricKind($metricKind)
  {
    $this->metricKind = $metricKind;
  }
  
  public function getMetricKind()
  {
    return $this->metricKind;
  }
  
  public function setPoints($points)
  {
    $this->points = $points;
  }
  
  public function getPoints()
  {
    return $this->points;
  }
  
  public function setResource(GoogleApiMonitoredResource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setUnit($unit)
  {
    $this->unit = $unit;
  }
  
  public function getUnit()
  {
    return $this->unit;
  }
  
  public function setValueType($valueType)
  {
    $this->valueType = $valueType;
  }
  
  public function getValueType()
  {
    return $this->valueType;
  }
}


class_alias(GoogleMonitoringV3TimeSeries::class, 'Google_Service_DiscoveryEngine_GoogleMonitoringV3TimeSeries');
