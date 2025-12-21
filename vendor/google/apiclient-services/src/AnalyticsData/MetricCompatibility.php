<?php


namespace Google\Service\AnalyticsData;

class MetricCompatibility extends \Google\Model
{
  
  public const COMPATIBILITY_COMPATIBILITY_UNSPECIFIED = 'COMPATIBILITY_UNSPECIFIED';
  
  public const COMPATIBILITY_COMPATIBLE = 'COMPATIBLE';
  
  public const COMPATIBILITY_INCOMPATIBLE = 'INCOMPATIBLE';
  
  public $compatibility;
  protected $metricMetadataType = MetricMetadata::class;
  protected $metricMetadataDataType = '';

  
  public function setCompatibility($compatibility)
  {
    $this->compatibility = $compatibility;
  }
  
  public function getCompatibility()
  {
    return $this->compatibility;
  }
  
  public function setMetricMetadata(MetricMetadata $metricMetadata)
  {
    $this->metricMetadata = $metricMetadata;
  }
  
  public function getMetricMetadata()
  {
    return $this->metricMetadata;
  }
}


class_alias(MetricCompatibility::class, 'Google_Service_AnalyticsData_MetricCompatibility');
