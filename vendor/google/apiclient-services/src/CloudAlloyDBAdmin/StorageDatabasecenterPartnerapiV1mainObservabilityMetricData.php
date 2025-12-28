<?php


namespace Google\Service\CloudAlloyDBAdmin;

class StorageDatabasecenterPartnerapiV1mainObservabilityMetricData extends \Google\Model
{
  
  public const AGGREGATION_TYPE_AGGREGATION_TYPE_UNSPECIFIED = 'AGGREGATION_TYPE_UNSPECIFIED';
  
  public const AGGREGATION_TYPE_PEAK = 'PEAK';
  
  public const AGGREGATION_TYPE_P99 = 'P99';
  
  public const AGGREGATION_TYPE_P95 = 'P95';
  
  public const AGGREGATION_TYPE_CURRENT = 'CURRENT';
  
  public const METRIC_TYPE_METRIC_TYPE_UNSPECIFIED = 'METRIC_TYPE_UNSPECIFIED';
  
  public const METRIC_TYPE_CPU_UTILIZATION = 'CPU_UTILIZATION';
  
  public const METRIC_TYPE_MEMORY_UTILIZATION = 'MEMORY_UTILIZATION';
  
  public const METRIC_TYPE_NETWORK_CONNECTIONS = 'NETWORK_CONNECTIONS';
  
  public const METRIC_TYPE_STORAGE_UTILIZATION = 'STORAGE_UTILIZATION';
  
  public const METRIC_TYPE_STORAGE_USED_BYTES = 'STORAGE_USED_BYTES';
  
  public const METRIC_TYPE_NODE_COUNT = 'NODE_COUNT';
  
  public const METRIC_TYPE_MEMORY_USED_BYTES = 'MEMORY_USED_BYTES';
  
  public const METRIC_TYPE_PROCESSING_UNIT_COUNT = 'PROCESSING_UNIT_COUNT';
  
  public $aggregationType;
  
  public $metricType;
  
  public $observationTime;
  
  public $resourceName;
  protected $valueType = StorageDatabasecenterProtoCommonTypedValue::class;
  protected $valueDataType = '';

  
  public function setAggregationType($aggregationType)
  {
    $this->aggregationType = $aggregationType;
  }
  
  public function getAggregationType()
  {
    return $this->aggregationType;
  }
  
  public function setMetricType($metricType)
  {
    $this->metricType = $metricType;
  }
  
  public function getMetricType()
  {
    return $this->metricType;
  }
  
  public function setObservationTime($observationTime)
  {
    $this->observationTime = $observationTime;
  }
  
  public function getObservationTime()
  {
    return $this->observationTime;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setValue(StorageDatabasecenterProtoCommonTypedValue $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(StorageDatabasecenterPartnerapiV1mainObservabilityMetricData::class, 'Google_Service_CloudAlloyDBAdmin_StorageDatabasecenterPartnerapiV1mainObservabilityMetricData');
