<?php


namespace Google\Service\NetworkManagement;

class LoadBalancerBackend extends \Google\Collection
{
  
  public const HEALTH_CHECK_FIREWALL_STATE_HEALTH_CHECK_FIREWALL_STATE_UNSPECIFIED = 'HEALTH_CHECK_FIREWALL_STATE_UNSPECIFIED';
  
  public const HEALTH_CHECK_FIREWALL_STATE_CONFIGURED = 'CONFIGURED';
  
  public const HEALTH_CHECK_FIREWALL_STATE_MISCONFIGURED = 'MISCONFIGURED';
  protected $collection_key = 'healthCheckBlockingFirewallRules';
  
  public $displayName;
  
  public $healthCheckAllowingFirewallRules;
  
  public $healthCheckBlockingFirewallRules;
  
  public $healthCheckFirewallState;
  
  public $uri;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setHealthCheckAllowingFirewallRules($healthCheckAllowingFirewallRules)
  {
    $this->healthCheckAllowingFirewallRules = $healthCheckAllowingFirewallRules;
  }
  
  public function getHealthCheckAllowingFirewallRules()
  {
    return $this->healthCheckAllowingFirewallRules;
  }
  
  public function setHealthCheckBlockingFirewallRules($healthCheckBlockingFirewallRules)
  {
    $this->healthCheckBlockingFirewallRules = $healthCheckBlockingFirewallRules;
  }
  
  public function getHealthCheckBlockingFirewallRules()
  {
    return $this->healthCheckBlockingFirewallRules;
  }
  
  public function setHealthCheckFirewallState($healthCheckFirewallState)
  {
    $this->healthCheckFirewallState = $healthCheckFirewallState;
  }
  
  public function getHealthCheckFirewallState()
  {
    return $this->healthCheckFirewallState;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(LoadBalancerBackend::class, 'Google_Service_NetworkManagement_LoadBalancerBackend');
