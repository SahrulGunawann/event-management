<?php


namespace Google\Service\Aiplatform;

class IntelligenceCloudAutomlXpsMetricEntry extends \Google\Collection
{
  protected $collection_key = 'systemLabels';
  
  public $argentumMetricId;
  public $doubleValue;
  
  public $int64Value;
  
  public $metricName;
  protected $systemLabelsType = IntelligenceCloudAutomlXpsMetricEntryLabel::class;
  protected $systemLabelsDataType = 'array';

  
  public function setArgentumMetricId($argentumMetricId)
  {
    $this->argentumMetricId = $argentumMetricId;
  }
  
  public function getArgentumMetricId()
  {
    return $this->argentumMetricId;
  }
  public function setDoubleValue($doubleValue)
  {
    $this->doubleValue = $doubleValue;
  }
  public function getDoubleValue()
  {
    return $this->doubleValue;
  }
  
  public function setInt64Value($int64Value)
  {
    $this->int64Value = $int64Value;
  }
  
  public function getInt64Value()
  {
    return $this->int64Value;
  }
  
  public function setMetricName($metricName)
  {
    $this->metricName = $metricName;
  }
  
  public function getMetricName()
  {
    return $this->metricName;
  }
  
  public function setSystemLabels($systemLabels)
  {
    $this->systemLabels = $systemLabels;
  }
  
  public function getSystemLabels()
  {
    return $this->systemLabels;
  }
}


class_alias(IntelligenceCloudAutomlXpsMetricEntry::class, 'Google_Service_Aiplatform_IntelligenceCloudAutomlXpsMetricEntry');
