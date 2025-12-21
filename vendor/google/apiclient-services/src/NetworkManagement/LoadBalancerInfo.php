<?php


namespace Google\Service\NetworkManagement;

class LoadBalancerInfo extends \Google\Collection
{
  
  public const BACKEND_TYPE_BACKEND_TYPE_UNSPECIFIED = 'BACKEND_TYPE_UNSPECIFIED';
  
  public const BACKEND_TYPE_BACKEND_SERVICE = 'BACKEND_SERVICE';
  
  public const BACKEND_TYPE_TARGET_POOL = 'TARGET_POOL';
  
  public const BACKEND_TYPE_TARGET_INSTANCE = 'TARGET_INSTANCE';
  
  public const LOAD_BALANCER_TYPE_LOAD_BALANCER_TYPE_UNSPECIFIED = 'LOAD_BALANCER_TYPE_UNSPECIFIED';
  
  public const LOAD_BALANCER_TYPE_INTERNAL_TCP_UDP = 'INTERNAL_TCP_UDP';
  
  public const LOAD_BALANCER_TYPE_NETWORK_TCP_UDP = 'NETWORK_TCP_UDP';
  
  public const LOAD_BALANCER_TYPE_HTTP_PROXY = 'HTTP_PROXY';
  
  public const LOAD_BALANCER_TYPE_TCP_PROXY = 'TCP_PROXY';
  
  public const LOAD_BALANCER_TYPE_SSL_PROXY = 'SSL_PROXY';
  protected $collection_key = 'backends';
  
  public $backendType;
  
  public $backendUri;
  protected $backendsType = LoadBalancerBackend::class;
  protected $backendsDataType = 'array';
  
  public $healthCheckUri;
  
  public $loadBalancerType;

  
  public function setBackendType($backendType)
  {
    $this->backendType = $backendType;
  }
  
  public function getBackendType()
  {
    return $this->backendType;
  }
  
  public function setBackendUri($backendUri)
  {
    $this->backendUri = $backendUri;
  }
  
  public function getBackendUri()
  {
    return $this->backendUri;
  }
  
  public function setBackends($backends)
  {
    $this->backends = $backends;
  }
  
  public function getBackends()
  {
    return $this->backends;
  }
  
  public function setHealthCheckUri($healthCheckUri)
  {
    $this->healthCheckUri = $healthCheckUri;
  }
  
  public function getHealthCheckUri()
  {
    return $this->healthCheckUri;
  }
  
  public function setLoadBalancerType($loadBalancerType)
  {
    $this->loadBalancerType = $loadBalancerType;
  }
  
  public function getLoadBalancerType()
  {
    return $this->loadBalancerType;
  }
}


class_alias(LoadBalancerInfo::class, 'Google_Service_NetworkManagement_LoadBalancerInfo');
