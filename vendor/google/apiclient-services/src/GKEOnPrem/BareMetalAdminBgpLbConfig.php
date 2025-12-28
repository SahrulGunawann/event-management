<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminBgpLbConfig extends \Google\Collection
{
  protected $collection_key = 'bgpPeerConfigs';
  protected $addressPoolsType = BareMetalAdminLoadBalancerAddressPool::class;
  protected $addressPoolsDataType = 'array';
  
  public $asn;
  protected $bgpPeerConfigsType = BareMetalAdminBgpPeerConfig::class;
  protected $bgpPeerConfigsDataType = 'array';
  protected $loadBalancerNodePoolConfigType = BareMetalAdminLoadBalancerNodePoolConfig::class;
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
  
  public function setLoadBalancerNodePoolConfig(BareMetalAdminLoadBalancerNodePoolConfig $loadBalancerNodePoolConfig)
  {
    $this->loadBalancerNodePoolConfig = $loadBalancerNodePoolConfig;
  }
  
  public function getLoadBalancerNodePoolConfig()
  {
    return $this->loadBalancerNodePoolConfig;
  }
}


class_alias(BareMetalAdminBgpLbConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminBgpLbConfig');
