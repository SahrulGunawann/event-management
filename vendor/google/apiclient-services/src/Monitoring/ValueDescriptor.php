<?php


namespace Google\Service\Monitoring;

class ValueDescriptor extends \Google\Model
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
  
  public $key;
  
  public $metricKind;
  
  public $unit;
  
  public $valueType;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setMetricKind($metricKind)
  {
    $this->metricKind = $metricKind;
  }
  
  public function getMetricKind()
  {
    return $this->metricKind;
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


class_alias(ValueDescriptor::class, 'Google_Service_Monitoring_ValueDescriptor');
