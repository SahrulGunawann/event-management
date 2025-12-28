<?php


namespace Google\Service\Compute;

class BackendServiceLocalityLoadBalancingPolicyConfig extends \Google\Model
{
  protected $customPolicyType = BackendServiceLocalityLoadBalancingPolicyConfigCustomPolicy::class;
  protected $customPolicyDataType = '';
  protected $policyType = BackendServiceLocalityLoadBalancingPolicyConfigPolicy::class;
  protected $policyDataType = '';

  
  public function setCustomPolicy(BackendServiceLocalityLoadBalancingPolicyConfigCustomPolicy $customPolicy)
  {
    $this->customPolicy = $customPolicy;
  }
  
  public function getCustomPolicy()
  {
    return $this->customPolicy;
  }
  
  public function setPolicy(BackendServiceLocalityLoadBalancingPolicyConfigPolicy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
}


class_alias(BackendServiceLocalityLoadBalancingPolicyConfig::class, 'Google_Service_Compute_BackendServiceLocalityLoadBalancingPolicyConfig');
