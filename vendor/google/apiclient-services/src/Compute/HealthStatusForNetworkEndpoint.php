<?php


namespace Google\Service\Compute;

class HealthStatusForNetworkEndpoint extends \Google\Model
{
  
  public const HEALTH_STATE_DRAINING = 'DRAINING';
  
  public const HEALTH_STATE_HEALTHY = 'HEALTHY';
  
  public const HEALTH_STATE_UNHEALTHY = 'UNHEALTHY';
  
  public const HEALTH_STATE_UNKNOWN = 'UNKNOWN';
  
  public const IPV6_HEALTH_STATE_DRAINING = 'DRAINING';
  
  public const IPV6_HEALTH_STATE_HEALTHY = 'HEALTHY';
  
  public const IPV6_HEALTH_STATE_UNHEALTHY = 'UNHEALTHY';
  
  public const IPV6_HEALTH_STATE_UNKNOWN = 'UNKNOWN';
  protected $backendServiceType = BackendServiceReference::class;
  protected $backendServiceDataType = '';
  protected $forwardingRuleType = ForwardingRuleReference::class;
  protected $forwardingRuleDataType = '';
  protected $healthCheckType = HealthCheckReference::class;
  protected $healthCheckDataType = '';
  protected $healthCheckServiceType = HealthCheckServiceReference::class;
  protected $healthCheckServiceDataType = '';
  
  public $healthState;
  
  public $ipv6HealthState;

  
  public function setBackendService(BackendServiceReference $backendService)
  {
    $this->backendService = $backendService;
  }
  
  public function getBackendService()
  {
    return $this->backendService;
  }
  
  public function setForwardingRule(ForwardingRuleReference $forwardingRule)
  {
    $this->forwardingRule = $forwardingRule;
  }
  
  public function getForwardingRule()
  {
    return $this->forwardingRule;
  }
  
  public function setHealthCheck(HealthCheckReference $healthCheck)
  {
    $this->healthCheck = $healthCheck;
  }
  
  public function getHealthCheck()
  {
    return $this->healthCheck;
  }
  
  public function setHealthCheckService(HealthCheckServiceReference $healthCheckService)
  {
    $this->healthCheckService = $healthCheckService;
  }
  
  public function getHealthCheckService()
  {
    return $this->healthCheckService;
  }
  
  public function setHealthState($healthState)
  {
    $this->healthState = $healthState;
  }
  
  public function getHealthState()
  {
    return $this->healthState;
  }
  
  public function setIpv6HealthState($ipv6HealthState)
  {
    $this->ipv6HealthState = $ipv6HealthState;
  }
  
  public function getIpv6HealthState()
  {
    return $this->ipv6HealthState;
  }
}


class_alias(HealthStatusForNetworkEndpoint::class, 'Google_Service_Compute_HealthStatusForNetworkEndpoint');
