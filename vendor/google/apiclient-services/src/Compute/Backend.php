<?php


namespace Google\Service\Compute;

class Backend extends \Google\Collection
{
  
  public const BALANCING_MODE_CONNECTION = 'CONNECTION';
  
  public const BALANCING_MODE_CUSTOM_METRICS = 'CUSTOM_METRICS';
  
  public const BALANCING_MODE_RATE = 'RATE';
  
  public const BALANCING_MODE_UTILIZATION = 'UTILIZATION';
  
  public const PREFERENCE_DEFAULT = 'DEFAULT';
  
  public const PREFERENCE_PREFERENCE_UNSPECIFIED = 'PREFERENCE_UNSPECIFIED';
  
  public const PREFERENCE_PREFERRED = 'PREFERRED';
  protected $collection_key = 'customMetrics';
  
  public $balancingMode;
  
  public $capacityScaler;
  protected $customMetricsType = BackendCustomMetric::class;
  protected $customMetricsDataType = 'array';
  
  public $description;
  
  public $failover;
  
  public $group;
  
  public $maxConnections;
  
  public $maxConnectionsPerEndpoint;
  
  public $maxConnectionsPerInstance;
  
  public $maxRate;
  
  public $maxRatePerEndpoint;
  
  public $maxRatePerInstance;
  
  public $maxUtilization;
  
  public $preference;

  
  public function setBalancingMode($balancingMode)
  {
    $this->balancingMode = $balancingMode;
  }
  
  public function getBalancingMode()
  {
    return $this->balancingMode;
  }
  
  public function setCapacityScaler($capacityScaler)
  {
    $this->capacityScaler = $capacityScaler;
  }
  
  public function getCapacityScaler()
  {
    return $this->capacityScaler;
  }
  
  public function setCustomMetrics($customMetrics)
  {
    $this->customMetrics = $customMetrics;
  }
  
  public function getCustomMetrics()
  {
    return $this->customMetrics;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFailover($failover)
  {
    $this->failover = $failover;
  }
  
  public function getFailover()
  {
    return $this->failover;
  }
  
  public function setGroup($group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
  
  public function setMaxConnections($maxConnections)
  {
    $this->maxConnections = $maxConnections;
  }
  
  public function getMaxConnections()
  {
    return $this->maxConnections;
  }
  
  public function setMaxConnectionsPerEndpoint($maxConnectionsPerEndpoint)
  {
    $this->maxConnectionsPerEndpoint = $maxConnectionsPerEndpoint;
  }
  
  public function getMaxConnectionsPerEndpoint()
  {
    return $this->maxConnectionsPerEndpoint;
  }
  
  public function setMaxConnectionsPerInstance($maxConnectionsPerInstance)
  {
    $this->maxConnectionsPerInstance = $maxConnectionsPerInstance;
  }
  
  public function getMaxConnectionsPerInstance()
  {
    return $this->maxConnectionsPerInstance;
  }
  
  public function setMaxRate($maxRate)
  {
    $this->maxRate = $maxRate;
  }
  
  public function getMaxRate()
  {
    return $this->maxRate;
  }
  
  public function setMaxRatePerEndpoint($maxRatePerEndpoint)
  {
    $this->maxRatePerEndpoint = $maxRatePerEndpoint;
  }
  
  public function getMaxRatePerEndpoint()
  {
    return $this->maxRatePerEndpoint;
  }
  
  public function setMaxRatePerInstance($maxRatePerInstance)
  {
    $this->maxRatePerInstance = $maxRatePerInstance;
  }
  
  public function getMaxRatePerInstance()
  {
    return $this->maxRatePerInstance;
  }
  
  public function setMaxUtilization($maxUtilization)
  {
    $this->maxUtilization = $maxUtilization;
  }
  
  public function getMaxUtilization()
  {
    return $this->maxUtilization;
  }
  
  public function setPreference($preference)
  {
    $this->preference = $preference;
  }
  
  public function getPreference()
  {
    return $this->preference;
  }
}


class_alias(Backend::class, 'Google_Service_Compute_Backend');
