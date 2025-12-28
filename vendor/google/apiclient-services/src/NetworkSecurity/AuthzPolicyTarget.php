<?php


namespace Google\Service\NetworkSecurity;

class AuthzPolicyTarget extends \Google\Collection
{
  
  public const LOAD_BALANCING_SCHEME_LOAD_BALANCING_SCHEME_UNSPECIFIED = 'LOAD_BALANCING_SCHEME_UNSPECIFIED';
  
  public const LOAD_BALANCING_SCHEME_INTERNAL_MANAGED = 'INTERNAL_MANAGED';
  
  public const LOAD_BALANCING_SCHEME_EXTERNAL_MANAGED = 'EXTERNAL_MANAGED';
  
  public const LOAD_BALANCING_SCHEME_INTERNAL_SELF_MANAGED = 'INTERNAL_SELF_MANAGED';
  protected $collection_key = 'resources';
  
  public $loadBalancingScheme;
  
  public $resources;

  
  public function setLoadBalancingScheme($loadBalancingScheme)
  {
    $this->loadBalancingScheme = $loadBalancingScheme;
  }
  
  public function getLoadBalancingScheme()
  {
    return $this->loadBalancingScheme;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
}


class_alias(AuthzPolicyTarget::class, 'Google_Service_NetworkSecurity_AuthzPolicyTarget');
