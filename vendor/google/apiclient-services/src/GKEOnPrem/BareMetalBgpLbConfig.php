<?php


namespace Google\Service\GKEOnPrem;

class BareMetalBgpLbConfig extends \Google\Collection
{
  protected $collection_key = 'bgpPeerConfigs';
  protected $addressPoolsType = BareMetalLoadBalancerAddressPool::class;
  protected $addressPoolsDataType = 'array';
  
  public $asn;
  protected $bgpPeerConfigsType = BareMetalBgpPeerConfig::class;
  protected $bgpPeerConfigsDataType = 'array';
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
  
  public function setAsn($asn)
  {
    $this->asn = $asn;
  }
  
  public function getAsn()
  {
    return $this->asn;
  }
  
  public function setBgpPeerConfigs($bgpPeerConfigs)
  {
    $this->bgpPeerConfigs = $bgpPeerConfigs;
  }
  
  public function getBgpPeerConfigs()
  {
    return $this->bgpPeerConfigs;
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


class_alias(BareMetalBgpLbConfig::class, 'Google_Service_GKEOnPrem_BareMetalBgpLbConfig');
