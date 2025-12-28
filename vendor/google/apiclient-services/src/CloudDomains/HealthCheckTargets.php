<?php


namespace Google\Service\CloudDomains;

class HealthCheckTargets extends \Google\Collection
{
  protected $collection_key = 'internalLoadBalancer';
  
  public $externalEndpoints;
  protected $internalLoadBalancerType = LoadBalancerTarget::class;
  protected $internalLoadBalancerDataType = 'array';

  
  public function setExternalEndpoints($externalEndpoints)
  {
    $this->externalEndpoints = $externalEndpoints;
  }
  
  public function getExternalEndpoints()
  {
    return $this->externalEndpoints;
  }
  
  public function setInternalLoadBalancer($internalLoadBalancer)
  {
    $this->internalLoadBalancer = $internalLoadBalancer;
  }
  
  public function getInternalLoadBalancer()
  {
    return $this->internalLoadBalancer;
  }
}


class_alias(HealthCheckTargets::class, 'Google_Service_CloudDomains_HealthCheckTargets');
