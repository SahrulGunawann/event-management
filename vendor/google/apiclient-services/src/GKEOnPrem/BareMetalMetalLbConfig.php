<?php


namespace Google\Service\GKEOnPrem;

class BareMetalMetalLbConfig extends \Google\Collection
{
  protected $collection_key = 'addressPools';
  protected $addressPoolsType = BareMetalLoadBalancerAddressPool::class;
  protected $addressPoolsDataType = 'array';
  protected $loadBalancerNodePoolConfigType = BareMetalLoadBalancerNodePoolConfig::class;
  protected $loadBalancerNodePoolConfigDataType = '';

  
  public function setAddressPools($addressPools)
  {
    $this->addressPools = $addressPools;
  }
  
  public function getAddressPools()
  {
    return $this->addressPools;
  }
  
  public function setLoadBalancerNodePoolConfig(BareMetalLoadBalancerNodePoolConfig $loadBalancerNodePoolConfig)
  {
    $this->loadBalancerNodePoolConfig = $loadBalancerNodePoolConfig;
  }
  
  public function getLoadBalancerNodePoolConfig()
  {
    return $this->loadBalancerNodePoolConfig;
  }
}


class_alias(BareMetalMetalLbConfig::class, 'Google_Service_GKEOnPrem_BareMetalMetalLbConfig');
