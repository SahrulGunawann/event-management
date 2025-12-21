<?php


namespace Google\Service\NetworkManagement;

class LoadBalancerBackendInfo extends \Google\Model
{
  
  public const HEALTH_CHECK_FIREWALLS_CONFIG_STATE_HEALTH_CHECK_FIREWALLS_CONFIG_STATE_UNSPECIFIED = 'HEALTH_CHECK_FIREWALLS_CONFIG_STATE_UNSPECIFIED';
  
  public const HEALTH_CHECK_FIREWALLS_CONFIG_STATE_FIREWALLS_CONFIGURED = 'FIREWALLS_CONFIGURED';
  
  public const HEALTH_CHECK_FIREWALLS_CONFIG_STATE_FIREWALLS_PARTIALLY_CONFIGURED = 'FIREWALLS_PARTIALLY_CONFIGURED';
  
  public const HEALTH_CHECK_FIREWALLS_CONFIG_STATE_FIREWALLS_NOT_CONFIGURED = 'FIREWALLS_NOT_CONFIGURED';
  
  public const HEALTH_CHECK_FIREWALLS_CONFIG_STATE_FIREWALLS_UNSUPPORTED = 'FIREWALLS_UNSUPPORTED';
  
  public $backendBucketUri;
  
  public $backendServiceUri;
  
  public $healthCheckFirewallsConfigState;
  
  public $healthCheckUri;
  
  public $instanceGroupUri;
  
  public $instanceUri;
  
  public $name;
  
  public $networkEndpointGroupUri;
  
  public $pscGoogleApiTarget;
  
  public $pscServiceAttachmentUri;

  
  public function setBackendBucketUri($backendBucketUri)
  {
    $this->backendBucketUri = $backendBucketUri;
  }
  
  public function getBackendBucketUri()
  {
    return $this->backendBucketUri;
  }
  
  public function setBackendServiceUri($backendServiceUri)
  {
    $this->backendServiceUri = $backendServiceUri;
  }
  
  public function getBackendServiceUri()
  {
    return $this->backendServiceUri;
  }
  
  public function setHealthCheckFirewallsConfigState($healthCheckFirewallsConfigState)
  {
    $this->healthCheckFirewallsConfigState = $healthCheckFirewallsConfigState;
  }
  
  public function getHealthCheckFirewallsConfigState()
  {
    return $this->healthCheckFirewallsConfigState;
  }
  
  public function setHealthCheckUri($healthCheckUri)
  {
    $this->healthCheckUri = $healthCheckUri;
  }
  
  public function getHealthCheckUri()
  {
    return $this->healthCheckUri;
  }
  
  public function setInstanceGroupUri($instanceGroupUri)
  {
    $this->instanceGroupUri = $instanceGroupUri;
  }
  
  public function getInstanceGroupUri()
  {
    return $this->instanceGroupUri;
  }
  
  public function setInstanceUri($instanceUri)
  {
    $this->instanceUri = $instanceUri;
  }
  
  public function getInstanceUri()
  {
    return $this->instanceUri;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkEndpointGroupUri($networkEndpointGroupUri)
  {
    $this->networkEndpointGroupUri = $networkEndpointGroupUri;
  }
  
  public function getNetworkEndpointGroupUri()
  {
    return $this->networkEndpointGroupUri;
  }
  
  public function setPscGoogleApiTarget($pscGoogleApiTarget)
  {
    $this->pscGoogleApiTarget = $pscGoogleApiTarget;
  }
  
  public function getPscGoogleApiTarget()
  {
    return $this->pscGoogleApiTarget;
  }
  
  public function setPscServiceAttachmentUri($pscServiceAttachmentUri)
  {
    $this->pscServiceAttachmentUri = $pscServiceAttachmentUri;
  }
  
  public function getPscServiceAttachmentUri()
  {
    return $this->pscServiceAttachmentUri;
  }
}


class_alias(LoadBalancerBackendInfo::class, 'Google_Service_NetworkManagement_LoadBalancerBackendInfo');
