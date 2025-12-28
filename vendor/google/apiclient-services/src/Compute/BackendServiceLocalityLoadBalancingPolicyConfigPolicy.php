<?php


namespace Google\Service\Compute;

class BackendServiceLocalityLoadBalancingPolicyConfigPolicy extends \Google\Model
{
  public const NAME_INVALID_LB_POLICY = 'INVALID_LB_POLICY';
  
  public const NAME_LEAST_REQUEST = 'LEAST_REQUEST';
  
  public const NAME_MAGLEV = 'MAGLEV';
  
  public const NAME_ORIGINAL_DESTINATION = 'ORIGINAL_DESTINATION';
  
  public const NAME_RANDOM = 'RANDOM';
  
  public const NAME_RING_HASH = 'RING_HASH';
  
  public const NAME_ROUND_ROBIN = 'ROUND_ROBIN';
  
  public const NAME_WEIGHTED_GCP_RENDEZVOUS = 'WEIGHTED_GCP_RENDEZVOUS';
  
  public const NAME_WEIGHTED_MAGLEV = 'WEIGHTED_MAGLEV';
  
  public const NAME_WEIGHTED_ROUND_ROBIN = 'WEIGHTED_ROUND_ROBIN';
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(BackendServiceLocalityLoadBalancingPolicyConfigPolicy::class, 'Google_Service_Compute_BackendServiceLocalityLoadBalancingPolicyConfigPolicy');
