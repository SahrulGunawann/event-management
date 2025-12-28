<?php


namespace Google\Service\Dns;

class RRSetRoutingPolicyHealthCheckTargets extends \Google\Collection
{
  protected $collection_key = 'internalLoadBalancers';
  
  public $externalEndpoints;
  protected $internalLoadBalancersType = RRSetRoutingPolicyLoadBalancerTarget::class;
  protected $internalLoadBalancersDataType = 'array';

  
  public function setExternalEndpoints($externalEndpoints)
  {
    $this->externalEndpoints = $externalEndpoints;
  }
  
  public function getExternalEndpoints()
  {
    return $this->externalEndpoints;
  }
  
  public function setInternalLoadBalancers($internalLoadBalancers)
  {
    $this->internalLoadBalancers = $internalLoadBalancers;
  }
  
  public function getInternalLoadBalancers()
  {
    return $this->internalLoadBalancers;
  }
}


class_alias(RRSetRoutingPolicyHealthCheckTargets::class, 'Google_Service_Dns_RRSetRoutingPolicyHealthCheckTargets');
