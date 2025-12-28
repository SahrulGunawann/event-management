<?php


namespace Google\Service\Compute;

class HealthStatus extends \Google\Model
{
  public const HEALTH_STATE_HEALTHY = 'HEALTHY';
  public const HEALTH_STATE_UNHEALTHY = 'UNHEALTHY';
  public const IPV6_HEALTH_STATE_HEALTHY = 'HEALTHY';
  public const IPV6_HEALTH_STATE_UNHEALTHY = 'UNHEALTHY';
  
  public const WEIGHT_ERROR_INVALID_WEIGHT = 'INVALID_WEIGHT';
  
  public const WEIGHT_ERROR_MISSING_WEIGHT = 'MISSING_WEIGHT';
  
  public const WEIGHT_ERROR_UNAVAILABLE_WEIGHT = 'UNAVAILABLE_WEIGHT';
  
  public const WEIGHT_ERROR_WEIGHT_NONE = 'WEIGHT_NONE';
  
  public $annotations;
  
  public $forwardingRule;
  
  public $forwardingRuleIp;
  
  public $healthState;
  
  public $instance;
  
  public $ipAddress;
  
  public $ipv6Address;
  
  public $ipv6HealthState;
  
  public $port;
  
  public $weight;
  
  public $weightError;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setForwardingRule($forwardingRule)
  {
    $this->forwardingRule = $forwardingRule;
  }
  
  public function getForwardingRule()
  {
    return $this->forwardingRule;
  }
  
  public function setForwardingRuleIp($forwardingRuleIp)
  {
    $this->forwardingRuleIp = $forwardingRuleIp;
  }
  
  public function getForwardingRuleIp()
  {
    return $this->forwardingRuleIp;
  }
  
  public function setHealthState($healthState)
  {
    $this->healthState = $healthState;
  }
  
  public function getHealthState()
  {
    return $this->healthState;
  }
  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setIpv6Address($ipv6Address)
  {
    $this->ipv6Address = $ipv6Address;
  }
  
  public function getIpv6Address()
  {
    return $this->ipv6Address;
  }
  
  public function setIpv6HealthState($ipv6HealthState)
  {
    $this->ipv6HealthState = $ipv6HealthState;
  }
  
  public function getIpv6HealthState()
  {
    return $this->ipv6HealthState;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
  
  public function setWeight($weight)
  {
    $this->weight = $weight;
  }
  
  public function getWeight()
  {
    return $this->weight;
  }
  
  public function setWeightError($weightError)
  {
    $this->weightError = $weightError;
  }
  
  public function getWeightError()
  {
    return $this->weightError;
  }
}


class_alias(HealthStatus::class, 'Google_Service_Compute_HealthStatus');
