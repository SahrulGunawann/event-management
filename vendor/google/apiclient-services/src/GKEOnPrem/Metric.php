<?php


namespace Google\Service\GKEOnPrem;

class Metric extends \Google\Model
{
  
  public const METRIC_METRIC_ID_UNSPECIFIED = 'METRIC_ID_UNSPECIFIED';
  
  public const METRIC_NODES_TOTAL = 'NODES_TOTAL';
  
  public const METRIC_NODES_DRAINING = 'NODES_DRAINING';
  
  public const METRIC_NODES_UPGRADING = 'NODES_UPGRADING';
  
  public const METRIC_NODES_PENDING_UPGRADE = 'NODES_PENDING_UPGRADE';
  
  public const METRIC_NODES_UPGRADED = 'NODES_UPGRADED';
  
  public const METRIC_NODES_FAILED = 'NODES_FAILED';
  
  public const METRIC_NODES_HEALTHY = 'NODES_HEALTHY';
  
  public const METRIC_NODES_RECONCILING = 'NODES_RECONCILING';
  
  public const METRIC_NODES_IN_MAINTENANCE = 'NODES_IN_MAINTENANCE';
  
  public const METRIC_PREFLIGHTS_COMPLETED = 'PREFLIGHTS_COMPLETED';
  
  public const METRIC_PREFLIGHTS_RUNNING = 'PREFLIGHTS_RUNNING';
  
  public const METRIC_PREFLIGHTS_FAILED = 'PREFLIGHTS_FAILED';
  
  public const METRIC_PREFLIGHTS_TOTAL = 'PREFLIGHTS_TOTAL';
  
  public $doubleValue;
  
  public $intValue;
  
  public $metric;
  
  public $stringValue;

  public function setDoubleValue($doubleValue)
  {
    $this->doubleValue = $doubleValue;
  }
  public function getDoubleValue()
  {
    return $this->doubleValue;
  }
  
  public function setIntValue($intValue)
  {
    $this->intValue = $intValue;
  }
  
  public function getIntValue()
  {
    return $this->intValue;
  }
  
  public function setMetric($metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
}


class_alias(Metric::class, 'Google_Service_GKEOnPrem_Metric');
